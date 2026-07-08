<?php
include($_SERVER['DOCUMENT_ROOT'] . "/school_system/admin/layouts/header.php");

$hero_section = $conn->query("SELECT * FROM hero_section WHERE id = '1' LIMIT 1")->fetch_assoc();
$query = $conn->query("SELECT * FROM system_stats WHERE id = 1");
$stats = $query->fetch_assoc();


?>
<!-- Main Content -->
<main class="main-content">
    <!-- Topbar -->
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
            <div class="avatar">
                AD
            </div>
        </div>
    </header>

    <!-- Dashboard Pages -->
    <div class="dashboard-container">



        <div id="page-cms" class="page-content">
            <div class="page-header">
                <h1 class="page-title">គ្រប់គ្រងខ្លឹមសារវេបសាយ (CMS)</h1>
                <button class="btn-admin"><i class="fa-solid fa-save"></i> រក្សាទុកការផ្លាស់ប្តូរ</button>
            </div>

            <div class="grid-2">
                <!-- Hero Section Management -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">១. ផ្នែកខាងលើនៃទំព័រដើម (Hero Section)</h2>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        <form action="actions/hero_update.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $hero_section['id'] ?>">
                            <div class="form-group">
                                <label class="form-label">ចំណងជើង (Hero Title)</label>
                                <input type="text" name="hero_title" class="form-control" value="<?php echo $hero_section['hero_title'] ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">អត្ថបទបន្ទាប់បន្សំ (Hero Subtitle)</label>
                                <textarea class="form-control" name="hero_subtitle"><?php echo $hero_section['hero_subtitle'] ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">រូបភាព (Background Image URL)</label>
                                <input type="file" name="image" class="form-control" accept="image/png, image/jpeg">
                            </div>
                            <button type="sumit" name='update' class="btn-admin" style="width: 100%; justify-content: center;">កែប្រែផ្នែកនេះ</button>
                        </form>
                    </div>
                </div>


                <!-- Statistics Management -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">២. តួលេខស្ថិតិ (Global Statistics)</h2>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        <form action="actions/update_stats.php" method="POST">
                            <input type="hidden" name="id" value="1">

                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">សិស្សកំពុងសិក្សា</label>
                                    <input type="text" name="active_students" class="form-control" value="<?php echo htmlspecialchars($stats['active_students']); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">កម្មវិធីសិក្សា</label>
                                    <input type="text" name="academic_programs" class="form-control" value="<?php echo htmlspecialchars($stats['academic_programs']); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">អត្រាមានការងារធ្វើ</label>
                                    <input type="text" name="employment_rate" class="form-control" value="<?php echo htmlspecialchars($stats['employment_rate']); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">ដៃគូអន្តរជាតិ</label>
                                    <input type="text" name="international_partners" class="form-control" value="<?php echo htmlspecialchars($stats['international_partners']); ?>">
                                </div>
                            </div>

                            <button type="submit" name="update_stats" class="btn-admin" style="width: 100%; justify-content: center;">កែប្រែតួលេខ</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Featured Programs Management -->
            <div class="card mt-4">
                <div class="card-header">
                    <h2 class="card-title">៣. កម្មវិធីសិក្សាលេចធ្លោរ (Featured Programs)</h2>
                    <button class="btn-admin" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;"><i class="fa-solid fa-plus"></i> បន្ថែមកម្មវិធី</button>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>រូបភាព</th>
                                <th>ប្រភេទមុខវិជ្ជា (Tag)</th>
                                <th>ឈ្មោះកម្មវិធីសិក្សា</th>
                                <th>ការពិពណ៌នាសង្ខេប</th>
                                <th>សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody id="cms-programs-table">
                            <!-- Populated by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <?php
    include($_SERVER['DOCUMENT_ROOT'] . "/school_system/admin/layouts/footer.php")


    ?>