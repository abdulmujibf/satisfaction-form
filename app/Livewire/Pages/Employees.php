<?php

namespace App\Livewire\Pages;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Ticket;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class Employees extends Component
{
    use WithPagination;

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public string $formName = '';

    public string $formEmail = '';

    /** @var int|string|null */
    public $formDepartmentId = null;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'dept', except: '')]
    public string $filterDepartment = '';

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

        $resetPageKeys = ['search', 'filterDepartment', 'perPage'];

        if (in_array($fullPath, $resetPageKeys, true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterDepartment = '';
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
        $employee = Employee::query()->findOrFail($id);
        $this->editingId = $employee->id;
        $this->formName = $employee->name;
        $this->formEmail = $employee->email;
        $this->formDepartmentId = $employee->department_id;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->formName = '';
        $this->formEmail = '';
        $this->formDepartmentId = null;
        $this->resetValidation();
    }

    public function save(): void
    {
        if ($this->formDepartmentId === '' || $this->formDepartmentId === null) {
            $this->formDepartmentId = null;
        } else {
            $this->formDepartmentId = (int) $this->formDepartmentId;
        }

        $rules = [
            'formName' => ['required', 'string', 'max:255'],
            'formEmail' => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($this->editingId)],
            'formDepartmentId' => ['nullable', 'integer', 'exists:departments,id'],
        ];

        $this->validate($rules, [
            'formName.required' => 'Nama wajib diisi.',
            'formEmail.required' => 'Email wajib diisi.',
            'formEmail.email' => 'Format email tidak valid.',
            'formEmail.unique' => 'Email sudah terdaftar.',
        ], [
            'formName' => 'nama',
            'formEmail' => 'email',
            'formDepartmentId' => 'departemen',
        ]);

        if ($this->editingId !== null) {
            $employee = Employee::query()->findOrFail($this->editingId);
            $oldEmail = $employee->email;

            if ($oldEmail !== $this->formEmail) {
                $inUse = Ticket::query()
                    ->where(function ($q) use ($oldEmail) {
                        $q->where('email_end_user', $oldEmail)
                            ->orWhere('email_assignee', $oldEmail);
                    })
                    ->exists();

                if ($inUse) {
                    $this->addError('formEmail', 'Email tidak dapat diubah karena masih dipakai pada tiket.');

                    return;
                }
            }

            $employee->update([
                'name' => $this->formName,
                'email' => $this->formEmail,
                'department_id' => $this->formDepartmentId ?: null,
            ]);

            session()->flash('status', 'Data karyawan diperbarui.');
        } else {
            Employee::query()->create([
                'name' => $this->formName,
                'email' => $this->formEmail,
                'department_id' => $this->formDepartmentId ?: null,
            ]);

            session()->flash('status', 'Karyawan baru ditambahkan.');
        }

        $this->closeFormModal();
    }

    public function delete(int $id): void
    {
        $employee = Employee::query()->findOrFail($id);

        $inUse = Ticket::query()
            ->where(function ($q) use ($employee) {
                $q->where('email_end_user', $employee->email)
                    ->orWhere('email_assignee', $employee->email);
            })
            ->exists();

        if ($inUse) {
            session()->flash('error', 'Karyawan tidak dapat dihapus karena masih terhubung ke tiket (sebagai pemohon atau assignee).');

            return;
        }

        $employee->delete();
        session()->flash('status', 'Karyawan dihapus.');
        $this->resetPage();
    }

    #[Layout('layouts.app', ['title' => 'Daftar Karyawan', 'activeBar' => 'users'])]
    public function render()
    {
        $perPage = in_array($this->perPage, $this->allowedPerPage, true) ? $this->perPage : 10;

        $query = Employee::query()
            ->with('department')
            ->withCount([
                'ticketsAsEndUser as tickets_end_user_count',
            ]);

        $search = trim($this->search);
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like);
            });
        }

        if ($this->filterDepartment === '0') {
            $query->whereNull('department_id');
        } elseif ($this->filterDepartment !== '' && is_numeric($this->filterDepartment)) {
            $query->where('department_id', (int) $this->filterDepartment);
        }

        $sortField = in_array($this->sortField, $this->sortWhitelist, true) ? $this->sortField : 'name';
        $sortDir = $this->sortDirection === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sortField, $sortDir);

        $employees = $query->paginate($perPage)->withQueryString();

        $departments = Department::query()->orderBy('name')->get();

        return view('livewire.pages.employees', [
            'employees' => $employees,
            'departments' => $departments,
            'perPageOptions' => $this->allowedPerPage,
        ]);
    }
}
