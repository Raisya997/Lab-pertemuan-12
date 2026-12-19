<?php
declare(strict_types=1);

class MahasiswaController
{
    private Mahasiswa $model;

    public function __construct()
    {
        $this->model = new Mahasiswa(Database::connection());
    }

    public function index(): void
    {
        $mahasiswa = $this->model->all();
        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function create(): void
    {
        $data = ['id' => '', 'nim' => '', 'nama' => '', 'prodi' => '', 'email' => ''];
        $formAction = 'store';
        require __DIR__ . '/../Views/mahasiswa/form.php';
    }

    public function store(): void
    {
        verify_csrf();
        [$nim, $nama, $prodi, $email] = $this->validatedInput();
        $this->model->create($nim, $nama, $prodi, $email);
        redirect('/mahasiswa');
    }

    public function edit(): void
    {
        $data = $this->model->find((int) ($_GET['id'] ?? 0));
        if (!$data) {
            http_response_code(404);
            exit('Data mahasiswa tidak ditemukan.');
        }
        $formAction = 'update';
        require __DIR__ . '/../Views/mahasiswa/form.php';
    }

    public function update(): void
    {
        verify_csrf();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            http_response_code(400);
            exit('ID tidak valid.');
        }
        [$nim, $nama, $prodi, $email] = $this->validatedInput();
        $this->model->update($id, $nim, $nama, $prodi, $email);
        redirect('/mahasiswa');
    }

    public function delete(): void
    {
        verify_csrf();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->delete($id);
        }
        redirect('/mahasiswa');
    }

    private function validatedInput(): array
    {
        $nim = trim((string) ($_POST['nim'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $prodi = trim((string) ($_POST['prodi'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        if ($nim === '' || $nama === '' || $prodi === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            exit('Input tidak valid. Pastikan semua kolom diisi dan email benar.');
        }
        return [$nim, $nama, $prodi, $email];
    }
}
