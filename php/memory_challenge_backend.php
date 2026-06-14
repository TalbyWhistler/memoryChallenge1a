<?php 
        include 'memory_challenge_operations.php';
        $rawInput=file_get_contents('php://input');
        $jsonInput=json_decode($rawInput,true);
        $inputFunction=$jsonInput["function"];
        $outputMessage='';
        $outputArray=[];
        switch($inputFunction)
            {
                case("inputMeta"):
                    {
                        $outputMessage='Input meta control has fired';
                        $inputParams=$jsonInput["params"];
                        
                        $chapterChoice=$inputParams["chapter"];
                        
                        $figureLabelInput=$inputParams["figure"];
                        $keyLabelInput=$inputParams["keyHeader"];
                        $value0LabelInput=$inputParams["col0Header"];
                       // $value1LabelInput=$inputParams["col1Header"];
                       // $value2LabelInput=$inputParams["col2Header"];
                        if(isSet($inputParams["col1Header"]))
                            {
                                $value1LabelInput=$inputParams["col1Header"];
                            }
                            else 
                                {
                                    $value1LabelInput='';
                                }
                              if(isSet($inputParams["col2Header"]))
                            {
                                $value2LabelInput=$inputParams["col2Header"];
                            }
                            else 
                                {
                                    $value2LabelInput='';
                                }
                        //$value2LabelInput=$inputParams["col2Header"];

                        $outputMessage=inputMetadata($chapterChoice,$figureLabelInput,$keyLabelInput,$value0LabelInput,$value1LabelInput,$value2LabelInput);
                        
                        break;
                    }
            }
        echo json_encode($outputMessage);
?> 