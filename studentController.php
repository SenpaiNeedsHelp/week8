<?php
require_once __DIR__ . '/../models/studentModel.php';

// Normalize action routing and add light validation to avoid undefined indexes.
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        require __DIR__ . '/../views/students/create.php';
        break;

    case 'store':
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $course = trim($_POST['course'] ?? '');

        if ($name && $email && $course) {
            insertStudent($name, $email, $course);
        }

        header('Location: index.php');
        exit;

    case 'edit':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $student = $id ? getStudentById($id) : null;
        if (!$student) {
            header('Location: index.php');
            exit;
        }

        require __DIR__ . '/../views/students/edit.php';
        break;

    case 'update':
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $course = trim($_POST['course'] ?? '');

        if ($id && $name && $email && $course) {
            updateStudent($id, $name, $email, $course);
        }

        header('Location: index.php');
        exit;

    case 'delete':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($id) {
            deleteStudent($id);
        }
        header('Location: index.php');
        exit;

    default:
        $students = getAllStudents();
        require __DIR__ . '/../views/students/index.php';
}