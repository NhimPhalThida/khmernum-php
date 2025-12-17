<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khmer Date</title>

  
</head>
<body class="bg-light">

<?php
    date_default_timezone_set("Asia/Bangkok");

    $month = date("n");   // 1–12
    $day   = date("D");   // Mon, Tue, Wed...
    $year  = date("Y");   // 2025
    $numD  = date("j");   // 1–31

   
    $khmerMonths = [
        1=>'មករា',2=>'កុម្ភៈ',3=>'មីនា',4=>'មេសា',5=>'ឧសភា',6=>'មិថុនា',
        7=>'កក្កដា',8=>'សីហា',9=>'កញ្ញា',10=>'តុលា',11=>'វិច្ឆិកា',12=>'ធ្នូ'
    ];

   
    $khNum = ['០','១','២','៣','៤','៥','៦','៧','៨','៩',];

   
    function toKhmerNumber($number, $khNum) {
        return str_replace(
            ['0','1','2','3','4','5','6','7','8','9'],
            $khNum,
            $number
        );
    }

    $khDayNum  = toKhmerNumber($numD, $khNum);   
    $khYear    = toKhmerNumber($year, $khNum);   

  
    $khDays = [
        "Mon" => "ថ្ងៃចន្ទ",
        "Tue" => "ថ្ងៃអង្គារ",
        "Wed" => "ថ្ងៃពុធ",
        "Thu" => "ថ្ងៃព្រហស្បតិ៍",
        "Fri" => "ថ្ងៃសុក្រ",
        "Sat" => "ថ្ងៃសៅរ៍",
        "Sun" => "ថ្ងៃអាទិត្យ"
    ];

    $khDay = $khDays[$day];

    echo "<div class='container mt-5'>";
    echo "<div class='p-5 bg-success text-white rounded-4 text-center fs-1'>";
    echo "$khDay ទី $khDayNum ខែ {$khmerMonths[$month]} ឆ្នាំ $khYear";
    echo "</div></div>";
?>



</body>
</html>
