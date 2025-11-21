<!-- Yeh page ka heading hai -->
<h2>Add Student</h2>

<!-- Yeh form yahan se start hota hai, POST method use ho raha hai 
     taaki data URL me na dikhe -->
<form method="POST">

    <!-- Yeh label user ko batata hai ki yeh input naam ke liye hai -->
    <label>Name</label><br>

    <!-- Yeh text input hai jisme user student ka naam type karega.
         name="name" ka matlab backend me hum $_POST['name'] se value lenge -->
    <input type="text" name="name"><br><br>

    <!-- Yeh label email input ke liye hai -->
    <label>Email</label><br>

    <!-- Yeh email type input hai, browser khud check karega ki email sahi form me hai ya nahi -->
    <input type="email" name="email"><br><br>

    <!-- Yeh button form ki sari information server ko bhej deta hai -->
    <button type="submit">Submit</button>

</form>
<!-- Form yahan khatam hota hai -->