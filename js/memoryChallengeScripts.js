window.activeChapter=0;
window.activeFigure='';



function testMemory()
{
    console.log("Memory challenge");
}


function memoryChallengePageInit() 
{
    testMemory();
    attachMemoryStyleSheet();
}


function attachMemoryStyleSheet()
{
    const el=document.createElement('link');
    const loc='css/memoryChallengeStyles.css';
    el.rel='stylesheet';
    el.type='text/css';
    el.href=loc;
    document.head.appendChild(el);

}


function clearValue(id)
{
    if (document.getElementById(id))
    {
         document.getElementById(id).value='';
    }
   
}

function handleMemoryChoice() 
{
    console.log("handle memory choice");
    let chapterChoice=document.getElementById('chapterChoice').value;  
    let figureLabel=document.getElementById('figureLabelInput').value; 
    //console.log(metaValidateAndReturnInput());
    let params=metaValidateAndReturnInput();
    if (params)
    {
        console.log(params);
        document.getElementById("memoryChallengeStatusIndicator").innerHTML="Input Accepted";
        clearValue('chapterChoice');
        clearValue('figureLabelInput');
        clearValue('keyLabelInput');
        clearValue('value0LabelInput');
        clearValue('value1LabelInput');
        clearValue('value2LabelInput');
        window.activeChapter=chapterChoice;
        window.activeFigure=figureLabel;
        callMemoryBackend("inputMeta",params,afterMetaSubmit);
        //handleMetaSubmit(chapterChoice,figureLabel,params);
        //callMemoryBackend("inputMeta",params,console.log);
    }
    else
    {
         document.getElementById("memoryChallengeStatusIndicator").innerHTML="Invalid Input";
    }
    // validate the input and header labels as params
  //  console.log("Chapter:",chapterChoice,"Figure:",figureLabel);
     
}

function metaValidateAndReturnInput()
{
    console.log('metaValidate ');
    let col1=false;
    let col2=false;
    let chapterChoice=document.getElementById('chapterChoice').value;  
    let figureLabel=document.getElementById('figureLabelInput').value; 
    let keyHeader=document.getElementById('keyLabelInput').value;
    let col0Header=document.getElementById('value0LabelInput').value;
    let col1Header=document.getElementById('value1LabelInput').value;
    let col2Header=document.getElementById('value2LabelInput').value;
    if (chapterChoice.length==0 || figureLabel.length==0 || keyHeader.length==0 || col0Header.length==0)
    {
       
        return false;
    }
    if (col1Header.length>0) {col1=true};
    if (col2Header.length>0) {col2=true};
    if (!col1)
    {
            let params={chapter:chapterChoice,figure:figureLabel,keyHeader:keyHeader,col0Header:col0Header};
            return params;
    }
    else if (col1 && !col2)
    {
        let params={chapter:chapterChoice,figure:figureLabel,keyHeader:keyHeader,col0Header:col0Header,col1Header:col1Header};
        return params;
    }
    else 
    {
         let params={chapter:chapterChoice,figure:figureLabel,keyHeader:keyHeader,col0Header:col0Header,col1Header:col1Header,col2Header:col2Header};
         return params;
    }
    
    console.log("Chapter Choice Length",chapterChoice.length);
    console.log(chapterChoice+figureLabel+keyHeader+col0Header+col1Header+col2Header);
}


function handleMetaSubmit(chapter,figure,params)
{
    console.log("Make input panel ",chapter," ",figure);
    callMemoryBackend("inputMeta",'',afterMetaSubmit);
}

function afterMetaSubmit(data)
{
    document.getElementById("memoryChallengeStatusIndicator").innerHTML=data;
}


function callMemoryBackend(functionName,params,callback)
{
    const fetchTarget='php/memory_challenge_backend.php';
    let inputFunction=functionName;
    let inputPackage={function:functionName,params:params};
    inputPackage=JSON.stringify(inputPackage);
    fetch(fetchTarget,
        {
            method:'POST',
            headers:{'Content-Type':'Application/json'},
            body:inputPackage
        }
    )
    .then(response=>response.json())
    .then(data=>callback(data));
}

memoryChallengePageInit(); 

/*
    memoryTableMeta(
        chapter int,
        label varchar(20),
        keyLabel varchar(20),
        value0Label varchar(20),
        value1Label varchar(20),
        value2Label varchar(20)
    );

    memoryTableEntries(
        chapter int,
        label varchar(20),
        tableKey varchar(100),
        value0 varchar(100),
        value1 varchar(100),
        value2 varchar(100)
    );
*/