<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณปริมาตร</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .result-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        h2 { color: #333; }
        h3 {
            color: #28a745;
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .data-list {
            text-align: left;
            margin: 20px 0;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #555;
            font-weight: bold;
        }
        a:hover { color: #28a745; }
    </style>
</head>
<body>

    <div class="result-card">
        <h2>ผลการคำนวณ</h2>
        
        <div class="data-list">
            <?php
                // รับค่าจากฟอร์มที่ส่งมา
                $width = $_POST["width"];
                $length = $_POST["length"];
                $height = $_POST["height"];

                // แสดงค่าที่รับเข้ามา
                echo "ความกว้าง : " . $width . "<br>";
                echo "ความยาว : " . $length . "<br>";
                echo "ความสูง : " . $height . "<br>";

                // คำนวณปริมาตร: กว้าง × ยาว × สูง
                $volume = $width * $length * $height;
                
                echo "<h3>ปริมาตรทรงสี่เหลี่ยม คือ : " . $volume . "</h3>";
            ?>
        </div>

        <a href="index.php">← กลับหน้าแรก</a>
    </div>

</body>
</html>