<?php

class Controller {

    // View load karne ke liye helper function
    public function view($file, $data = []) {

        // File include karke usme $data available ho jayega
        require "./app/views/" . $file . ".php";
    }

    // Model load karne ke liye helper
    public function model($model) {

        // Model file include
        require "./app/models/" . $model . ".php";

        // Model ka object return
        return new $model();
    }
}
