<?php 
function createElement($type,$id,$class,$inner)
{
    $outputElement=
    '
        <'.$type.' id="'.$id.'" class="'.$class.'">'.$inner.'</'.$type.'>
    ';
    return $outputElement;
}

$br='</br>';
$memoryChallengeScriptLink='<script src="js/memoryChallengeScripts.js"></script>';
$chapterChoiceLabel=createElement('label','chapterChoiceLabel','label','Chapter');
$chapterChoiceInput=
    '
        <input type="number" id="chapterChoice" class="input"/>
    ';
$figureLabelLabel=createElement('label','figureLabelLabel','label','Figure Title');
$figureLabelInput=
'
    <input id="figureLabelInput" class="input"/>
';

$numColumns2='<input type="radio" id="columnChoice2" class="radio" checked="true" name="columnChoice" value="2"/>';
$numColumns3='<input type="radio" id="columnChoice3" class="radio" name="columnChoice" value="3"/>';
$numColumns4='<input type="radio" id="columnChoice4" class="radio" name="columnChoice" value="4"/>';
$columnsLabel2=createElement('label','columnsLabel2','label','2');
$columnsLabel3=createElement('label','columnsLabel3','label','3');
$columnsLabel4=createElement('label','columnsLabel4','label','4');
$columnsChoiceLabel=createElement('label','columnsChoiceLabel0','label','How many columns in the table?');
$readButton='<button onClick="handleReadButton()" id="memoryChoiceSubmitButton" class="submitButton">Read//Edit</button>';
$writeButton='<button onClick="handleWriteButton()" id="memoryChoiceSubmitButton" class="submitButton">Write//Create</button>';
$memoryChallengeStatusIndicator=createElement('p','memoryChallengeStatusIndicator','statusIndicator','Ready');
$statusIndicatorBox=createElement('div','memoryChallengeStatusIndicatorBox','statusIndicatorBox',$memoryChallengeStatusIndicator);

$columnsChoice=''
    .$numColumns2.$columnsLabel2.$numColumns3.$columnsLabel3.$numColumns4.$columnsLabel4;
$memoryChoiceCardContents=''
    .$chapterChoiceInput 
    .$chapterChoiceLabel 
    .$br 
    .$figureLabelInput 
    .$figureLabelLabel 
    .$br 
   // .$columnsChoiceLabel 
  //  .$br
   // .$columnsChoice
   // .$br 
   
    ;


$keyLabelInput='<input id="keyLabelInput" class="input"/>';
$value0LabelInput='<input id="value0LabelInput" class="input" />';
$value1LabelInput='<input id="value1LabelInput" class="input" />';
$value2LabelInput='<input id="value2LabelInput" class="input" />';
$keyLabelLabel=createElement('label','keyLabelLabel','label','Key Column Header');
$value0Label=createElement('label','value0LabelLabel','label','column 0 header');
$value1Label=createElement('label','value0LabelLabel','label','column 1 header');
$value2Label=createElement('label','value0LabelLabel','label','column 2 header');

$metaPanelContents=''
        .$br
        .$keyLabelInput.$keyLabelLabel 
        .$br
        .$value0LabelInput.$value0Label
        .$br
        .$value1LabelInput.$value1Label
        .$br
        .$value2LabelInput.$value2Label
        .$br
         .$readButton.$writeButton
        .$br 
        .$statusIndicatorBox
        ;

$metaInputPanel=createElement('div','metaInputPanel','inputPanel',$metaPanelContents);



$chapterChoiceCard=createElement('div','memoryChoiceCard','card',$memoryChoiceCardContents);
$title=createElement('h1','appTitle','title','Memory Challenge Input');
$fetchSoFarOut=createElement('p','fetchSoFarOutput','outputArea','');

$appContents=''
    .$title  
    .$memoryChallengeScriptLink
    .$memoryChoiceCardContents
    .$metaPanelContents    
     .$br 
     .$fetchSoFarOut
    ;
$appContainer=createElement('div','memoryContainer','container',$appContents);




echo $appContainer;

?>