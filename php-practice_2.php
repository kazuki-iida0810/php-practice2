<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) {
     if ($i % 20 === 0) {
         echo "tic-tac \n";
     } elseif ($i % 4 === 0) {
         echo "tic \n";
     } elseif ($i % 5 === 0) {
         echo "tac \n";
     } else {
         echo $i . "\n";
     }
}

// Q2 多次元連想配列

$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

// Q2-1
echo $personalInfos[1]["name"] . "の電話番号は" . $personalInfos[1]["tel"] . "です。";

// Q2-2
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];


$i = 1;

foreach($personalInfos as $personal => $Info) {

    echo $i . "番目の";
    echo $Info['name'] . "の";
    echo "メールアドレスは" . $Info['mail'] . "で、";
    echo "電話番号は" . $Info['tel'] . "です。\n";

    $i++;
}

//Q2-3
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

$ageList = [25, 30, 18];

$personalInfos = [];
foreach ($ageList as $i => $age) {
    
    $personalInfos[$i] ['age'] = $age;
    
}

var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
    
    public function showInfo()
    {
        echo "学籍番号" . $this->studentId . "番の生徒は";
        echo $this->studentName . "です。";
    }
}

$student = new Student(120, '山田');

$student->showInfo();



// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName . "は" . $subject . "の授業に参加しました。";
        echo "学籍番号：" . $this->studentId;
    }
    
    public function showInfo()
    {
        
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');

$yamada->showInfo();





// Q5 定義済みクラス

// Q5-1
$date = new DateTime('2021-03-15');

$date->modify('-1 month');

echo $date->format('Y-m-d');


//Q5 2
$today = new datetime('2021-03-02');
$birthday = new datetime('1992-04-25');

$diff = $today->diff($birthday);

echo "あの日から" . $diff->days . "日経過しました。";





?>