<?php
$page = "students";
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/header.php");
$id = $_GET['id'];

$student = $conn->query("SELECT students.id, students.name, students.years,students.fac_id, students.gpa, faculties.name AS facultie_name
FROM students
JOIN faculties ON faculties.id = students.fac_id WHERE students.id = '$id'")->fetch_assoc();

$facultie = $conn->query("SELECT * FROM faculties");


?>

<!-- Main Content -->
<main class="main-content">
    <header class="topbar">
        <div class="search-bar">
            <i class="fa-solid fa-search text-gray-400"></i>
            <input type="text" placeholder="ស្វែងរកសិស្ស, សិស្ស..." style="font-family: inherit;">
        </div>

        <div class="user-menu">
            <div class="icon-btn">
                <i class="fa-regular fa-bell"></i>
                <span class="badge">៣</span>
            </div>
            <div class="avatar">AD</div>
        </div>
    </header>

    <div class="dashboard-container">
        <div id="page-create-student" class="page-content">
            <div class="page-header">
                <h1 class="page-title">កែប្រែសិស្ស</h1>
                <a href="<?php echo $url . "students" ?>" class="btn-admin" style="background-color: #6b7280;"><i class="fa-solid fa-arrow-left"></i> ត្រឡប់ក្រោយ</a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ព័ត៌មានសិស្ស</h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <form action="actions/update.php" method="POST">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <input type="hidden" name="id" value="<?php echo $student['id'] ?>">
                            <div class="form-group">
                                <label>ឈ្មោះ</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $student['name'] ?>" placeholder="បញ្ចូលឈ្មោះ">
                            </div>


                            <div class="form-group">
                                <label>ជ្រើសរើសមហាវិទ្យាល័យ៖</label>
                                <select name="faculties" class="form-control" required>
                                    <!-- <option value="" disabled selected>សូមជ្រើសរើស...</option> -->
                                   <?php
                                    if($facultie->num_rows > 0){
                                        while($faculties = $facultie->fetch_assoc()){?>
                                       <option value="<?php echo $faculties['id'] ?>" <?php echo $faculties['id']==$student['fac_id'] ?'selected':'' ?>><?php echo $faculties['name'] ?></option>
                                    <?php
                                        }
                                    }

                                    ?>
                                </select>
                            </div>
                           

                            <div class="form-group">
                                <label>ឆ្នាំសិក្សា</label>
                                <input type="number" name="year" class="form-control" value="<?php echo $student['years'] ?>" placeholder="បញ្ចូលឆ្នាំសិក្សា">
                            </div>
                            <div class="form-group">
                                <label>GPA</label>
                                <input type="number" name="gpa" class="form-control" value="<?php echo $student['gpa'] ?>" placeholder="បញ្ចូល GPA">
                            </div>

                        </div>
                        
                        <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                            <button type="submit" name="save" class="btn-admin">
                                <i class="fa-solid fa-save"></i> រក្សាទុក
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>




<?php include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/footer.php"); ?>