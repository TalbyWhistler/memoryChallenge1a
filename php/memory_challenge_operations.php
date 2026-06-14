<?php 

function inputMetadata($chapter,$figure,$keyLabel,$col0Label,$col1Label,$col2Label)
{
    include 'db_connect.php';
    $stmt=$conn->prepare("insert into memorytablemeta values(?,?,?,?,?,?)");
    $stmt->bind_param("isssss",$chapter,$figure,$keyLabel,$col0Label,$col1Label,$col2Label);
    $returnMessage='';
    if ($stmt->execute())
        {
            $returnMessage='Record updated';
        }
        else 
            {
                $returnMessage='Record update failed';
            }
    return $returnMessage;

}


?>