<?php
include("conn.php"); // make sure this connects to your DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action    = $_POST['action'] ?? '';
    $studentID = $_POST['studentID'] ?? '';
    $subjectID = $_POST['subjectID'] ?? '';
    $finals    = $_POST['finals'] ?? '';

    if ($action === "update") {
        $stmt = $conn->prepare("UPDATE tbl_finals SET finals=? WHERE studentID=? AND subjectID=?");
        $stmt->bind_param("sii", $finals, $studentID, $subjectID);

        if ($stmt->execute()) {
            echo "✅ Grade updated successfully!";
        } else {
            echo "❌ Failed to update grade: " . $conn->error;
        }
        $stmt->close();

    } elseif ($action === "delete") {
        $stmt = $conn->prepare("DELETE FROM tbl_finals WHERE studentID=? AND subjectID=?");
        $stmt->bind_param("ii", $studentID, $subjectID);

        if ($stmt->execute()) {
            echo "🗑️ Grade deleted successfully!";
        } else {
            echo "❌ Failed to delete grade: " . $conn->error;
        }
        $stmt->close();

    } else {
        echo "⚠️ Invalid action.";
    }
} else {
    echo "⚠️ Invalid request.";
}
