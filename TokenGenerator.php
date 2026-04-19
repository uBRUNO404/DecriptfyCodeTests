<?php
//comente este começo e use o bloco de baixo para o brute force, depois descomente este bloco para gerar o token com o valor encontrado
//$email = "hello@fake.thm";
$email = "admin@fake.thm";
$constant_value = 99999; //Será que o valor é 99999? Teste e descubra

function calculate_seed_value($email, $constant_value){
    $email_length = strlen($email);
    $email_hex = hexdec(substr($email, 0 ,8));
    $seed_value = hexdec($email_length + $constant_value + $email_hex);

    return $seed_value;
}

$seed_value = calculate_seed_value($email, $constant_value);
mt_srand($seed_value);
$random = mt_rand();
$invite_code = base64_encode($random);

echo "invite code: " . $invite_code . "\n";
echo "random: " . $random . "\n";

//    ----NOTAS PARA A RESOLUÇÃO DO DESAFIO----

/*alpha@fake.thm - len (14)
invite final = MTM0ODMzNzEyMG==
random = 1348337122

alpha@f - hexdec = 43770

$email_length = 14
$email_hex = 43770
$seed_value = x + 14 + 43770
$random = 1348337120
*/

#Inicio - Bloco do brute force (btw o valor encontrado foi xxxxx, sem spoilers por aqui hehe

/*
$num = 0;
$random = 1348337122;
$random2 = 0;
$email = "alpha@fake.thm";

function calculate_seed_value($email, $num){
    $email_length = strlen($email);
    $email_hex = hexdec(substr($email, 0 ,8));
    $seed_value = hexdec($email_length + $num + $email_hex);

    return $seed_value;
    }
while (1==1){
if ($random != $random2){
        ++$num;
        $seed_value = calculate_seed_value($email, $num);
        mt_srand($seed_value);
        $random2 = mt_rand();
        echo "constant [" . $num . "] failed\n";
    }else{
        echo "constant [" . $num . "] success\n";
        break;
    }
}*/
?>