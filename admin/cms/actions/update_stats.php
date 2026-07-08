<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if (isset($_POST['update_stats'])) {
    $id = $_POST['id'];
    $active_students = $_POST['active_students'];
    $academic_programs = $_POST['academic_programs'];
    $employment_rate = $_POST['employment_rate'];
    $international_partners = $_POST['international_partners'];
    $stmt = $conn->prepare("UPDATE system_stats SET active_students = ?, academic_programs = ?, employment_rate = ?, international_partners = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $active_students, $academic_programs, $employment_rate, $international_partners, $id);
    
    if ($stmt->execute()) {
        header("location: $url/cms?status=success");
        exit();
    } else {
        echo "ការកែប្រែតួលេខបានបរាជ័យ៖ " . $conn->error;
    }
    
    $stmt->close();
} else {
    echo "ការស្នើសុំមិនត្រឹមត្រូវឡើយ។";
}
?>