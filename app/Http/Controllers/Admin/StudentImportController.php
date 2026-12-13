<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentImportController extends Controller
{
    private const COLUMNS = ['name', 'last_name', 'mother_last_name', 'rut', 'email', 'career_code'];

    public function create(): View
    {
        return view('admin.import', ['columns' => self::COLUMNS]);
    }

    /** Todo o nada: si una fila falla, no se crea ningún alumno. */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'extensions:csv,txt', 'max:2048']]);

        $lines = file($request->file('file')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $header = str_replace("\u{FEFF}", '', (string) array_shift($lines));
        $separator = str_contains($header, ';') ? ';' : ',';

        if (array_map('trim', str_getcsv($header, $separator, escape: '')) !== self::COLUMNS || $lines === []) {
            throw ValidationException::withMessages(['file' => 'El archivo debe tener el encabezado '.implode(',', self::COLUMNS).' y al menos una fila.']);
        }

        $created = DB::transaction(function () use ($lines, $separator): array {
            $created = [];

            foreach ($lines as $index => $line) {
                $values = array_map('trim', str_getcsv($line, $separator, escape: ''));
                $row = count($values) === count(self::COLUMNS) ? array_combine(self::COLUMNS, $values) : [];
                $validator = Validator::make($row, [
                    'name' => ['required', 'max:255'],
                    'last_name' => ['required', 'max:255'],
                    'mother_last_name' => ['required', 'max:255'],
                    'rut' => ['required', 'max:12', 'unique:users,rut'],
                    'email' => ['required', 'email', 'unique:users,email'],
                    'career_code' => ['required', 'exists:careers,code'],
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages(['file' => 'Fila '.($index + 2).': '.$validator->errors()->first()]);
                }

                $password = Str::password(12, symbols: false);
                $user = User::create([...collect($row)->except('career_code')->all(), 'role' => Role::Student, 'password' => $password, 'must_change_password' => true]);
                $user->student()->create(['career_id' => Career::query()->where('code', $row['career_code'])->value('id')]);
                $created[] = ['email' => $row['email'], 'password' => $password];
            }

            return $created;
        });

        return back()->with('status', count($created).' alumnos creados.')->with('credentials', $created);
    }
}
