<?php

namespace App\Livewire\Pages;

use App\Models\User;
use App\Services\UserImport\InvalidUserImportException;
use App\Services\UserImport\UserImportFileService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Users extends Component
{
    use WithFileUploads;
    use WithPagination;

    public bool $showFormModal = false;

    public bool $showImportModal = false;

    public ?int $editingId = null;

    public string $formName = '';

    public string $formEmail = '';

    public string $formPassword = '';

    /** @var TemporaryUploadedFile|null */
    public $excelFile = null;

    /** @var TemporaryUploadedFile|null */
    public $jsonFile = null;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'per_page', except: 10)]
    public int $perPage = 10;

    public string $sortField = 'name';

    public string $sortDirection = 'asc';

    /** @var list<int> */
    protected array $allowedPerPage = [10, 25, 50, 100];

    /** @var list<string> */
    protected array $sortWhitelist = ['name', 'email', 'created_at'];

    public function updatedPerPage(mixed $value): void
    {
        $v = (int) $value;
        $this->perPage = in_array($v, $this->allowedPerPage, true) ? $v : 10;
    }

    public function updated($fullPath, $newValue): void
    {
        if (str_starts_with((string) $fullPath, 'paginators')) {
            return;
        }

        if (in_array($fullPath, ['search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->perPage = 10;
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if (! in_array($field, $this->sortWhitelist, true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $user = User::query()->findOrFail($id);
        $this->editingId = $user->id;
        $this->formName = $user->name;
        $this->formEmail = $user->email;
        $this->formPassword = '';
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function openImportModal(): void
    {
        $this->excelFile = null;
        $this->jsonFile = null;
        $this->resetValidation();
        $this->showImportModal = true;
    }

    public function closeImportModal(): void
    {
        $this->showImportModal = false;
        $this->excelFile = null;
        $this->jsonFile = null;
        $this->resetValidation();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->formName = '';
        $this->formEmail = '';
        $this->formPassword = '';
        $this->resetValidation();
    }

    public function save(): void
    {
        $isEditing = $this->editingId !== null;

        $rules = [
            'formName' => ['required', 'string', 'max:255'],
            'formEmail' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->editingId)],
            'formPassword' => $isEditing
                ? ['nullable', 'string', 'min:8', 'max:255']
                : ['required', 'string', 'min:8', 'max:255'],
        ];

        $this->validate($rules, [
            'formName.required' => 'Nama wajib diisi.',
            'formEmail.required' => 'Email wajib diisi.',
            'formEmail.email' => 'Format email tidak valid.',
            'formEmail.unique' => 'Email sudah terdaftar.',
            'formPassword.required' => 'Password wajib diisi.',
            'formPassword.min' => 'Password minimal 8 karakter.',
        ], [
            'formName' => 'nama',
            'formEmail' => 'email',
            'formPassword' => 'password',
        ]);

        $payload = [
            'name' => $this->formName,
            'email' => $this->formEmail,
        ];

        if ($this->formPassword !== '') {
            $payload['password'] = $this->formPassword;
        }

        if ($isEditing) {
            User::query()->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Pengguna diperbarui.');
        } else {
            User::query()->create($payload);
            session()->flash('status', 'Pengguna baru ditambahkan.');
        }

        $this->closeFormModal();
    }

    public function delete(int $id): void
    {
        if ($id === Auth::id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun yang sedang login.');

            return;
        }

        User::query()->findOrFail($id)->delete();
        session()->flash('status', 'Pengguna dihapus.');
        $this->resetPage();
    }

    public function importUsers(): void
    {
        $hasExcel = $this->excelFile !== null;
        $hasJson = $this->jsonFile !== null;

        if (! $hasExcel && ! $hasJson) {
            $this->addError('excelFile', 'Unggah file Excel/CSV atau JSON.');

            return;
        }

        $this->validate(
            [
                'excelFile' => [$hasExcel ? 'required' : 'nullable', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
                'jsonFile' => [$hasJson ? 'required' : 'nullable', 'file', 'mimes:json', 'max:10240'],
            ],
            [
                'excelFile.required' => 'File Excel wajib diunggah.',
                'excelFile.mimes' => 'File Excel harus berformat .xlsx, .xls, atau .csv.',
                'excelFile.max' => 'Ukuran file Excel maksimal 10 MB.',
                'jsonFile.required' => 'File JSON wajib diunggah.',
                'jsonFile.mimes' => 'File JSON harus berformat .json.',
                'jsonFile.max' => 'Ukuran file JSON maksimal 10 MB.',
            ],
            [
                'excelFile' => 'file Excel',
                'jsonFile' => 'file JSON',
            ],
        );

        try {
            $importer = app(UserImportFileService::class);
            $rows = [];

            if ($hasExcel) {
                $excelPath = $this->excelFile->getRealPath();
                if ($excelPath === false) {
                    $this->addError('excelFile', 'Berkas tidak dapat diproses. Coba unggah ulang.');

                    return;
                }
                $rows = array_merge($rows, $importer->parseExcel($excelPath));
            }

            if ($hasJson) {
                $jsonPath = $this->jsonFile->getRealPath();
                if ($jsonPath === false) {
                    $this->addError('jsonFile', 'Berkas tidak dapat diproses. Coba unggah ulang.');

                    return;
                }
                $rows = array_merge($rows, $importer->parseJson($jsonPath));
            }

            if ($rows === []) {
                session()->flash('error', 'Tidak ada baris data untuk diimpor.');

                return;
            }

            $created = 0;
            $skipped = 0;
            $failed = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                $line = $index + 2;
                $name = trim((string) ($row['name'] ?? $row['nama'] ?? ''));
                $email = trim((string) ($row['email'] ?? ''));
                $password = trim((string) ($row['password'] ?? ''));

                if ($name === '' || $email === '') {
                    $failed++;
                    $errors[] = "Baris {$line}: nama dan email wajib diisi.";

                    continue;
                }

                if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $failed++;
                    $errors[] = "Baris {$line}: format email tidak valid ({$email}).";

                    continue;
                }

                if (User::query()->where('email', $email)->exists()) {
                    $skipped++;

                    continue;
                }

                if ($password !== '' && strlen($password) < 8) {
                    $failed++;
                    $errors[] = "Baris {$line}: password minimal 8 karakter.";

                    continue;
                }

                User::query()->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password !== '' ? $password : 'password',
                ]);

                $created++;
            }

            $summary = "Impor selesai: {$created} ditambahkan, {$skipped} dilewati (email duplikat), {$failed} gagal.";
            session()->flash('status', $summary);

            if ($errors !== []) {
                session()->flash('import_errors', array_slice($errors, 0, 10));
            }
        } catch (InvalidUserImportException $e) {
            if ($e->field !== null) {
                $this->addError($e->field, $e->getMessage());
            } else {
                session()->flash('error', $e->getMessage());
            }

            return;
        }

        $this->closeImportModal();
        $this->resetPage();
    }

    #[Layout('layouts.app', ['title' => 'Manajemen Pengguna', 'activeBar' => 'admin_users'])]
    public function render()
    {
        $perPage = in_array($this->perPage, $this->allowedPerPage, true) ? $this->perPage : 10;

        $query = User::query();

        $search = trim($this->search);
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like);
            });
        }

        $sortField = in_array($this->sortField, $this->sortWhitelist, true) ? $this->sortField : 'name';
        $sortDir = $this->sortDirection === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sortField, $sortDir);

        $users = $query->paginate($perPage)->withQueryString();

        return view('livewire.pages.users', [
            'users' => $users,
            'perPageOptions' => $this->allowedPerPage,
        ]);
    }
}
