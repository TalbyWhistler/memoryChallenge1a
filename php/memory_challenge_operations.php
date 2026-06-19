<?php 

function inputMetadata($chapter,$figure,$keyLabel,$col0Label,$col1Label,$col2Label)
{
    include 'db_connect.php';
    $stmt=$conn->prepare("delete from memorytablemeta where chapter=? and label=?");
    $stmt->bind_param("is",$chapter,$figure);
    $stmt->execute();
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


function submitValues($chapter,$figure,$value0,$value1,$value2,$value3)
{
    include 'db_connect.php';
    $outputMessage='';
    $stmt=$conn->prepare("insert into memorytableentries values(?,?,?,?,?,?)");
    $stmt->bind_param("isssss",$chapter,$figure,$value0,$value1,$value2,$value3);
    if ($stmt->execute())
        {
            $outputMessage='Values submitted';
        }
        else 
            {
                $outputMessage='error submitting values';
            }
    return $outputMessage;
}

function fetchData($chapter,$label)
{
    include 'db_connect.php';
    $stmt=$conn->prepare("select * from memorytableentries where chapter=? and label=?");
    $stmt->bind_param("is",$chapter,$label);
    $outputMessage='';
    $outputArray=[];
    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $chapter=$row["chapter"];
                    $label=$row["label"];
                    $tableKey=$row["tableKey"];
                    $value0=$row["value0"];
                    $value1=$row["value1"];
                    $value2=$row["value2"];
                    $unitArray=['chapter'=>$chapter,'figure'=>$label,'tableKey'=>$tableKey,'value0'=>$value0,'value1'=>$value1,'value2'=>$value2];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
        else 
            {
                $outputMessage='Fetch failed';
            }
    return $outputMessage;
}

function deleteRow($chapter,$figure,$keyValue)
{
    include 'db_connect.php';
    $outputMessage='';
    $stmt=$conn->prepare("delete from memorytableentries where chapter=? and label=? and tableKey=?");
    $stmt->bind_param("iss",$chapter,$figure,$keyValue);
    if ($stmt->execute())
        {
            $outputMessage='Entry deleted';
        }
        else 
        {
            $outputMessage='Error deleting row';

        }
    return $outputMessage;
}

function fetchMetadata($chapter,$figure)
{
    include 'db_connect.php';
    $outputMessage='';
    $outputArray=[];
    $outputMessage='Fetch metadata operation '.$chapter.' '.$figure;
    $stmt=$conn->prepare("select * from memorytablemeta where chapter=? and label=?");
    $stmt->bind_param("is",$chapter,$figure);
    
    
    $metadataOutput=[];
    $dataOutput=[];
    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            
            if ($results)
                {
                    while($row=$results->fetch_assoc())
                    {
                        
                        $label=$figure;
                        $keyLabel=$row["keyLabel"];
                        $value0Label=$row["value0Label"];
                        $value1Label=isset($row["value1Label"])?$row["value1Label"]:'';
                        $value2Label=isset($row["value2Label"])?$row["value2Label"]:'';
                        $unitArray=['chapter'=>$chapter,'figure'=>$figure,'keyLabel'=>$keyLabel,'value0Label'=>$value0Label,'value1Label'=>$value1Label,'value2Label'=>$value2Label];
                        array_push($metadataOutput,$unitArray);
                    }
                }
           
            
            $stmt=$conn->prepare("select * from memorytableentries where chapter=? and label=?");
            
            $stmt->bind_param("is",$chapter,$figure);
            $stmt->execute();
            $results=$stmt->get_result();
            if ($results)
                {
                     while($row=$results->fetch_assoc())
                    {
                        $chapter=$row["chapter"]; 
                        $figure=$row["label"] ;
                        $key=$row["tableKey"];
                        $value0=$row["value0"]; 
                        $value1=isset($row["value1"])?$row["value1"]:'';
                        $value2=isset($row["value2"])?$row["value2"]:'';
                        $unitArray=["chapter"=>$chapter,"figure"=>$figure,"tableKey"=>$key,"value0"=>$value0,"value1"=>$value1,"value2"=>$value2];
                        array_push($dataOutput,$unitArray);                  
                    }
                }
           
            
            $outputPackage=['metaData'=>$metadataOutput,'data'=>$dataOutput];

            return $outputPackage;
        }
        else 
            {
                $outputMessage='query failed';
            }
    return $outputMessage;
}

?>