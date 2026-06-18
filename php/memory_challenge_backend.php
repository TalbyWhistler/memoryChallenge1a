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

                case("fetchData"):
                    {
                        $params=$jsonInput["params"];
                        $chapter=$params["chapter"];
                        $label=$params["figure"];
                        $outputMessage='Fetch data far control has fired chapter '.$chapter.' label '.$label;
                        $outputMessage=fetchData($chapter,$label);
                        break;
                    }
                case("fetchSoFarMetadata"):
                    {
                        $outputMessage='Fetch so far metadata has control has fired';
                        break;
                    }
                case("fetchMetadata"):
                    {
                        $params=$jsonInput["params"];
                        $chapter=$params["chapter"];
                        $label=$params["figure"];
                        $outputMessage=fetchMetadata($chapter,$label);
                        break;
                    }
                case("submitValues"):
                    {
                        $params=$jsonInput["params"];
                        $chapter=$params["chapter"];
                        $figure=$params["figure"];
                        $value0=$params["value0"]; 
                        $value1=$params["value1"]; 
                        $value2=$params["value2"]; 
                        $value3=$params["value3"];
                        $outputMessage=submitValues($chapter,$figure,$value0,$value1,$value2,$value3);
                        break;
                    }
                case("deleteRow"):
                    {
                        $params=$jsonInput["params"];
                        $chapter=$params["chapter"];
                        $figure=$params["figure"];
                        $keyValue=$params["keyValue"];
                        $outputMessage=deleteRow($chapter,$figure,$keyValue);
                        break;
                    }
            }
        echo json_encode($outputMessage);
?> 