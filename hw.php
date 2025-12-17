<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js">
</head>
<body>
    <?php
        date_default_timezone_set("Asia/Bangkok");

        $month = date("n");
        $day = date("D");
        $year = date("Y");
        $numD = date("j");
        //echo $month . ' ' . ' ' . $day . ' ' . $year . '' . $numD;
        $khmerMonths = [
            1  => 'មករា',
            2  => 'កុម្ភៈ',
            3  => 'មីនា',
            4  => 'មេសា',
            5  => 'ឧសភា',
            6  => 'មិថុនា',
            7  => 'កក្កដា',
            8  => 'សីហា',
            9  => 'កញ្ញា',
            10 => 'តុលា',
            11 => 'វិច្ឆិកា',
            12 => 'ធ្នូ'
        ];
        

        switch($day){
            case "Mon": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃចន្ទ៍ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break; 
            case "Tue": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃអង្គារ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break; 
            case "Wed": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃពុធ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break; 
            case "Thu": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃ​ ព្រហស្បតិ៍​ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break;             
            case "Fri": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃ សុក្រ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break;             
            case "Sat": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃ សៅរ៍ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break; 
            case "Sun": 
                echo "<h1 class='text-light bg-green'>ថ្ងៃ អាទិត្យ ទី $numD ខែ $khmerMonths[$month] ឆ្នាំ $year</h1>";
                break; 
        }
    ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"></script>
</body>
</html>
