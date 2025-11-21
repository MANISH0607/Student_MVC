<!-- Yeh page ka main title hai -->
<h2>Student List</h2>

<!-- Yeh link user ko Add Student wale page par le jata hai -->
<a href="http://localhost/Manish/My_Workspace/Student_MVC/app/views/student/create.php">Add Student</a>

<!-- Yeh table students ko list form me dikhane ke liye banaya gaya hai -->
<table border="1" cellpadding="8">

    <!-- Yeh table heading row hai jisme columns ke naam show hote hain -->
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <!-- Yeh PHP loop hai jo database se aayi har student row ko fetch karta hai -->
    <?php while($row = $students->fetch_assoc()): ?>

    <tr>
        <!-- Yeh student ki id show karta hai -->
        <td><?= $row['id'] ?></td>

        <!-- Yeh student ka name show karta hai -->
        <td><?= $row['name'] ?></td>

        <!-- Yeh student ka email show karta hai -->
        <td><?= $row['email'] ?></td>

        <!-- Delete button jise click karne par student delete wala controller run hoga -->
        <td>
            <a href="StudentController/delete/<?= $row['id'] ?>">
                Delete
            </a>
        </td>
    </tr>

    <?php endwhile; ?>
    <!-- Loop yahan khatam ho raha hai, yani sari rows table me print ho chuki hain -->

</table>
<!-- Table yahan khatam hota hai -->