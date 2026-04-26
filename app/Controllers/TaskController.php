<?php

require_once __DIR__ . '/../Models/Task.php';
require_once __DIR__ . '/../Helpers.php';

class TaskController {
    private $taskModel;

    public function __construct() {
        $this->taskModel = new Task();
    }

    public function index() {
        $tasks = $this->taskModel->all();
        // Extract array of objects/arrays so we can use object syntax like blade
        $tasksObj = array_map(function($t) {
            return (object) $t;
        }, $tasks);
        
        $tasksCount = count($tasksObj);

        // Load view and buffer it
        ob_start();
        require_once __DIR__ . '/../../views/tasks/index.php';
        $content = ob_get_clean();

        // Load layout
        $title = 'Daftar Tugas - TaskFlow';
        require_once __DIR__ . '/../../views/layouts/app.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['_csrf'] ?? '');

            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($title)) {
                $_SESSION['error'] = 'Judul tugas wajib diisi.';
                redirect('/');
            }

            $this->taskModel->create([
                'title' => $title,
                'description' => $description
            ]);

            $_SESSION['success'] = 'Tugas berhasil ditambahkan.';
            redirect('/');
        }
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['_csrf'] ?? '');

            $task = $this->taskModel->find($id);
            if (!$task) {
                $_SESSION['error'] = 'Tugas tidak ditemukan.';
                redirect('/');
            }

            // Check if it's a toggle completion request
            if (isset($_POST['toggle_completion']) && $_POST['toggle_completion'] == '1') {
                $isCompleted = $task['is_completed'] ? 0 : 1;
                $this->taskModel->update($id, ['is_completed' => $isCompleted]);
                
                $statusStr = $isCompleted ? 'diselesaikan' : 'dibuka kembali';
                $_SESSION['success'] = "Tugas berhasil $statusStr.";
            } else {
                // It's a standard update request
                $title = trim($_POST['title'] ?? '');
                $description = trim($_POST['description'] ?? '');

                if (empty($title)) {
                    $_SESSION['error'] = 'Judul tugas wajib diisi.';
                    redirect('/');
                }

                $this->taskModel->update($id, [
                    'title' => $title,
                    'description' => $description
                ]);
                $_SESSION['success'] = 'Tugas berhasil diperbarui.';
            }

            redirect('/');
        }
    }

    public function destroy($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['_csrf'] ?? '');
            
            // Allow _method=DELETE override
            if (isset($_POST['_method']) && $_POST['_method'] === 'DELETE') {
                $task = $this->taskModel->find($id);
                if ($task) {
                    $this->taskModel->delete($id);
                    $_SESSION['success'] = 'Tugas berhasil dihapus.';
                } else {
                    $_SESSION['error'] = 'Tugas tidak ditemukan.';
                }
            }
            redirect('/');
        }
    }
}
