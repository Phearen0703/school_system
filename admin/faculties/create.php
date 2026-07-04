<?php
$page = "faculties";
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/header.php");



?>

<!-- Main Content -->
<main class="main-content">
    <header class="topbar">
        <div class="search-bar">
            <i class="fa-solid fa-search text-gray-400"></i>
            <input type="text" placeholder="ស្វែងរកសិស្ស, វគ្គសិក្សា..." style="font-family: inherit;">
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
                <h1 class="page-title">បន្ថែមមហាវិទ្យាល័យ</h1>
                <a href="<?php echo $url . "faculties" ?>" class="btn-admin" style="background-color: #6b7280;"><i class="fa-solid fa-arrow-left"></i> ត្រឡប់ក្រោយ</a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ព័ត៌មានមហាវិទ្យាល័យ</h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <form action="actions/upload.php" method="POST">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>ឈ្មោះ</label>
                                <input type="text" name="name" class="form-control" placeholder="បញ្ចូលឈ្មោះ">
                            </div>
                           
                            <div class="form-group">
                                <label>សាខា</label>
                                <input type="text" name="brand" class="form-control" placeholder="បញ្ចូលសាខា">
                            </div>
                            <div class="form-group">
                                <label>ពិពណ៍នា</label>
                                <textarea  name="description" rows="2" cols="30" class="form-control" placeholder="Type here..."></textarea>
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