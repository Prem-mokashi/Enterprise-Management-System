 <?php
 function decryptForm($encrypt){
        $iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
        $key = 'c1c2c3c4c5c6c7c8d1d2d3d4d5d6d7d8c1c2c3c4c5c6c7c8d1d2d3d4d5d6d7d8';
        // $ct = 'Xb6oNWNnIWGhmY63/EK0YVKw7npjHdm0ourT/hxXzXM=';

        $ivBytes = hex2bin($iv);
        $keyBytes = hex2bin($key);
        $ctBytes = base64_decode($encrypt);

        $decrypt = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $keyBytes, $ctBytes, MCRYPT_MODE_CBC, $ivBytes));

        // echo $decrypt;
        return $decrypt;
    }

    function encryptionForm($params){
        $iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
        $key = 'c1c2c3c4c5c6c7c8d1d2d3d4d5d6d7d8c1c2c3c4c5c6c7c8d1d2d3d4d5d6d7d8';
        // $message = 'INFYSKY ';

        $ivBytes = hex2bin($iv);
        $keyBytes = hex2bin($key);

         $encrypt = rtrim(mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $keyBytes, $params, MCRYPT_MODE_CBC, $ivBytes));
        $ctBytes = base64_encode($encrypt);

        // echo $ctBytes;
        return $ctBytes;
    }

    ?>