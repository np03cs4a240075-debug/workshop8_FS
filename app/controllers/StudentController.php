<?php
require __DIR__ . '/../models/Student.php';

class StudentController {
    private $student;
    private $blade;

    public function __construct($conn, $blade) {
        $this->student = new Student($conn);
        $this->blade = $blade;
    }

    public function index() {
        $students = $this->student->all();
        echo $this->blade->render('students.index', compact('students'));
    }

    public function create() {
        echo $this->blade->render('students.create');
    }

    public function store() {
        $this->student->create(
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: /workshop8_FS/public/");
    }

    public function edit($id) {
        $student = $this->student->find($id);
        echo $this->blade->render('students.edit', compact('student'));
    }

    public function update($id) {
        $this->student->update(
            $id,
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: /workshop8_FS/public/");
    }

    public function delete($id) {
        $this->student->delete($id);
        header("Location: /workshop8_FS/public/");
    }
}
