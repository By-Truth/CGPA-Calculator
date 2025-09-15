<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $courses = $_POST['course'];
    $credits = $_POST['credit'];
    $grades  = $_POST['grade'];

    // Grade points mapping
    $gradePoints = [
        "A" => 5,
        "B" => 4,
        "C" => 3,
        "D" => 2,
        "E" => 1,
        "F" => 0
    ];

    $totalCreditUnits = 0;
    $totalGradePoints = 0;

    echo "<div class='result-card'>";
    echo "<h2>📊 Result Summary</h2>";
    echo "<table>
            <tr><th>Course</th><th>Credit Unit</th><th>Grade</th><th>Points</th></tr>";

    for ($i = 0; $i < count($courses); $i++) {
        $course = htmlspecialchars($courses[$i]);
        $credit = (int)$credits[$i];
        $grade  = strtoupper(trim($grades[$i]));

        if ($course && $credit > 0 && isset($gradePoints[$grade])) {
            $point = $gradePoints[$grade] * $credit;
            $totalGradePoints += $point;
            $totalCreditUnits += $credit;

            echo "<tr>
                    <td>$course</td>
                    <td>$credit</td>
                    <td>$grade</td>
                    <td>$point</td>
                  </tr>";
        }
    }

    echo "</table>";

    if ($totalCreditUnits > 0) {
        $cgpa = $totalGradePoints / $totalCreditUnits;
        echo "<div class='summary'>
                <p><strong>Total Credit Units:</strong> $totalCreditUnits</p>
                <p><strong>Total Grade Points:</strong> $totalGradePoints</p>
                <h2>🎓 CGPA: " . number_format($cgpa, 2) . "</h2>
              </div>";
    } else {
        echo "<p>No valid data to calculate CGPA.</p>";
    }
    echo "</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CGPA Calculator</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 30px;
            display: flex;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        input[type=text], input[type=number], select {
            padding: 10px;
            margin: 8px 5px;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 30%;
            font-size: 14px;
        }
        button {
            background: #3498db;
            border: none;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }
        button:hover {
            background: #2980b9;
        }
        .result-card {
            margin-top: 30px;
            background: #ecf0f1;
            padding: 20px;
            border-radius: 12px;
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
            padding: 10px;
            text-align: center;
        }
        td {
            padding: 8px;
            text-align: center;
        }
        .summary {
            margin-top: 15px;
            padding: 10px;
            background: #dff9fb;
            border-left: 5px solid #3498db;
            border-radius: 8px;
        }
    </style>
    <script>
        function addCourseRow() {
            const container = document.getElementById("courses");
            const row = document.createElement("div");
            row.innerHTML = `
                <input type="text" name="course[]" placeholder="Course Code" required>
                <input type="number" name="credit[]" placeholder="Credit Unit" min="1" required>
                <select name="grade[]" required>
                    <option value="">Grade</option>
                    <option>A</option>
                    <option>B</option>
                    <option>C</option>
                    <option>D</option>
                    <option>E</option>
                    <option>F</option>
                </select>`;
            container.appendChild(row);
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>🎓 Student CGPA Calculator</h1>
        <form method="post">
            <div id="courses">
                <div>
                    <input type="text" name="course[]" placeholder="Course Code" required>
                    <input type="number" name="credit[]" placeholder="Credit Unit" min="1" required>
                    <select name="grade[]" required>
                        <option value="">Grade</option>
                        <option>A</option>
                        <option>B</option>
                        <option>C</option>
                        <option>D</option>
                        <option>E</option>
                        <option>F</option>
                    </select>
                </div>
            </div>
            <button type="button" onclick="addCourseRow()">+ Add Course</button>
            <button type="submit">Calculate CGPA</button>
        </form>
    </div>
</body>
</html>
