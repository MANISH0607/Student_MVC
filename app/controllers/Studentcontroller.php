<?php

class StudentController extends Controller {

    // Default page — student list
    public function index() {

        // Student model load kiya
        $student = $this->model("Student");

        // Student list fetch ki
        $data = $student->all();

        // View ko data pass kiya
        $this->view("student/index", ["students" => $data]);
    }

    // New student add form + insert
    public function create() {

        // Agar form se data aaya hai (POST request)
        if($_SERVER['REQUEST_METHOD'] == 'POST') {

            // Model load
            $student = $this->model("Student");

            // Insert call
            $student->create($_POST['name'], $_POST['email']);

            // Back to home
            header("Location: /My_Workspace/Student_MVC/");
        }

        // Agar GET request hai
        $this->view("student/create");
    }

    // Student delete
    public function delete($id) {

        // Model load
        $student = $this->model("Student");

        // Delete call
        $student->delete($id);

        // Redirect
        header("Location: /Student_MVC/");
    }
}
?>