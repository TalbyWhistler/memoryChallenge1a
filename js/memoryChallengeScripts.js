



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

function writeToStatus(message)
{
    document.getElementById("memoryChallengeStatusIndicator").innerHTML=message;
}

function clearValue(id)
{
    if (document.getElementById(id))
    {
         document.getElementById(id).value='';
    }
   
}
function metaValidateAndReturnInputForRead()
{
    let chapterChoice=document.getElementById('chapterChoice').value;  
    let figureLabel=String(document.getElementById('figureLabelInput').value); 
    console.log('validate for read figurelabel',figureLabel);
    if (chapterChoice.length==0 || figureLabel.length==0)
    {
        return false;
    }
    else 
    {
        return {chapter:chapterChoice,figure:figureLabel};
    }
}
function metaValidateAndReturnInputForWrite()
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
     
        window.activeChapter=chapterChoice;
        window.activeFigure=figureLabel;
        callMemoryBackend("inputMeta",params,afterMetaSubmit);
        let figure=params["figure"];
        let chapter=params["chapter"];
     
    }
    else
    {
         document.getElementById("memoryChallengeStatusIndicator").innerHTML="Invalid Input";
    }
    
}

function handleMetaSubmit(chapter,figure,params)
{
    console.log("Make input panel ",chapter," ",figure);
    callMemoryBackend("inputMeta",'',afterMetaSubmit);
    callMemoryBackend("fetchMetaData",{chapter:chapter,figure:figure},handleGetMetadata);
}

function afterMetaSubmit(data)
{
    document.getElementById("memoryChallengeStatusIndicator").innerHTML=data;
    let chapter=document.getElementById("chapterChoice").value;
    let figure=document.getElementById("figureLabelInput").value;
    console.log("After meta submit",chapter,figure);
    callMemoryBackend("fetchMetadata",{chapter:chapter,label:figure},handleGetMetadata);
    
    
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

function printData(data)
{
    console.log(data);
}

async function getMetadata(chapter,figure)
{
    data=await callMemoryBackend("fetchMetadata",{chapter:chapter,figure:figure},handleGetMetadata);
}

function handleGetMetadata(data)
{
    //console.log(data);
    console.log('metadata output')
    console.log(data['metaData'][0]);
    let chapter=(data['metaData'][0]["chapter"]);
    let figure=(data['metaData'][0]["figure"]);

  //  console.log(data['metaData'][0]["keyLabel"]);
    let keyLabel=data['metaData'][0]["keyLabel"];
    let value0Label=data['metaData'][0]["value0Label"];
    let value1Label=data['metaData'][0]["value1Label"];
    let value2Label=data['metaData'][0]["value2Label"];

    let tableRows='';
    let tableOpener = 
    `
        <table><tbody>
    `;
    let tableCloser=
    `
        </tbody></table>
    `;
    let tableHeader=
    `
        <tr>
            <th>${keyLabel}</th>
            <th>${value0Label}</th>
            <th>${value1Label}</th>
            <th>${value2Label}</th>
            
        </tr>
    `;

    for(let i=0;i<data['data'].length;i++)
    {
        console.log(i);
        let keyValue=data['data'][i]["tableKey"];
        let value0=data['data'][i]["value0"];
        let value1=data['data'][i]["value1"];
        let value2=data['data'][i]["value2"];
        tableRows+=
        `
            <tr>
            
                <td>
                 <button id="rowDeleteButton" onClick="handleRowDeleteButton(${chapter},'${figure}','${keyValue}')">-</button>
                ${keyValue}
               
                </td>
                <td>${value0}</td>
                <td>${value1}</td>
                <td>${value2}</td>
            </tr>
        `;
    }

    let inputLine = 
    `
        <tr>
        <td><input id="rowInput0"/></td>
        <td><input id="rowInput1"/></td>
        <td><input id="rowInput2"/></td>
        <td><input id="rowInput3"/></td>
        <td><button id="rowSubmitButton" onClick="handleRowSubmitButton(${chapter},'${figure}')">+</button></td>    
        </tr>
    `;
    let tableOut=tableOpener+tableHeader+tableRows+inputLine+tableCloser;
    document.getElementById("fetchSoFarOutput").innerHTML=tableOut;
    let element=document.querySelector('#rowInput0');
    element.focus();
    console.log('data output');
    console.log(data['data']);
}

async function getData(chapter,figure)
{
    data=await callMemoryBackend("fetchData",{chapter:chapter,figure:figure},printData)
}

function handleReadButton()
{
    console.log("handle read");
    let data=metaValidateAndReturnInputForRead();
    if (data)
    {
         let chapter=data["chapter"];
         console.log('chapter data type',typeof(chapter));
         let figure=data["figure"];
         console.log('handle read');
         console.log('chapter',chapter,'figure',figure);
         getMetadata(Number(chapter),figure);
         writeToStatus('Record Retrieved');
        // getData(chapter,figure);
         
    }
    else 
    {
        console.log('invalid input');
        writeToStatus('Invalid input');
    }
    
}

function handleWriteButton()
{
    console.log("handle write");
    let data=metaValidateAndReturnInputForWrite();
    if (data)
    {
        console.log(data);
        callMemoryBackend("inputMeta",data,                 );
    }
    else 
    {
        console.log('invalid input');
        writeToStatus('Invalid input');
    }
    
}




function handleRowInputButton(chapter,figure,numColumns)
{
    console.log('handleRowInputButton',chapter,String(figure),numColumns);
}


function handleRowSubmitButton(chapter,figure)
{
    console.log('Handle Row Submit button chapter ',chapter,' figure',figure);
    let input0=document.getElementById("rowInput0").value;
    let input1=document.getElementById("rowInput1").value;
    let input2=document.getElementById("rowInput2").value;
    let input3=document.getElementById("rowInput3").value;
    let params={chapter:chapter,figure:figure,value0:input0,value1:input1,value2:input2,value3:input3};
    callMemoryBackend("submitValues",params,afterRowSubmit);
    
    console.log(input0,input1,input2,input3);
}

function afterRowSubmit(data)
{
    writeToStatus(data);
    handleReadButton();
}

function handleRowDeleteButton(chapter,figure,keyValue)
{
    console.log('handle row delete button ',chapter,figure,keyValue);
    let params={chapter:chapter,figure:figure,keyValue:keyValue};
    let functionName="deleteRow";
    callMemoryBackend(functionName,params,afterRowSubmit);
}
memoryChallengePageInit(); 
