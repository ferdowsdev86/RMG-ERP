var base_url = window.location.origin;
var start = 0;
$(document).keydown(function(event) {
    if (event.altKey && event.which === 88)
    {
        $('#appsModalCommand').modal('show');
        setTimeout(function(){
            $("#opinion").focus();
        }, 400);
    }
});

$(document).on('keyup','.opinion',function(e){
    if( e.which === 13){
        var keyword = $(this).val();
        if(keyword !== null && keyword !== ''){
            processGenerate(keyword)
        }
    }
});

function processGenerate(keyword){
    $.ajax({
        url : base_url+'/hr/command-opinion',
        method: 'get',
        data: {
          keyword:keyword
        },
        success: function( response ) {
            if(start === 1){
                $('#microphone').click();
            }else{
                $.notify(response.message, response.type);
            }
            if(response.type !== 'error'){
                if(response.player !== undefined){
                    $("#player").html(response.player);
                }
                if(response.type === 'success'){
                    $("#content-section").html(afterLoaderNormal);
                    setTimeout(function(){
                        window.location.href = response.url;
                    }, 2500);
                }

            }
            
        }
    });
}

// voice system
let recognition;
try {

    if ('webkitSpeechRecognition' in window) {
        recognition = new webkitSpeechRecognition();
    } else if ('SpeechRecognition' in window) {
        recognition = new SpeechRecognition();
    } else {
        console.log("Speech Recognition API is not supported in this browser.");
    }
    // var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    // var recognition = new SpeechRecognition();
}
catch(e) {
    console.log(e);
  // $.notify(e, 'error');
}

var voiceText = $('#opinion');
var noteContent = '';

/*-----------------------------
      Voice Recognition 
------------------------------*/
// If false, the recording will stop after a few seconds of silence.
// When true, the silence period is longer (about 15 seconds),
// allowing us to keep recording even when the user pauses. 
if(recognition){
    recognition.continuous = true;

    // This block is called every time the Speech APi captures a line. 
    recognition.onresult = function(event) {
        // event is a SpeechRecognitionEvent object.
        // It holds all the lines we have captured so far. 
        // We only need the current one.
        var current = event.resultIndex;

        // Get a transcript of what was said.
        var transcript = event.results[current][0].transcript;

        // Add the current transcript to the contents of our Note.
        // There is a weird bug on mobile, where everything is repeated twice.
        // There is no official solution so far so we have to handle an edge case.
        var mobileRepeatBug = (current == 1 && transcript == event.results[0][0].transcript);
        if(!mobileRepeatBug) {
            noteContent = transcript;
            if(noteContent !== "I don't understand what you mean"){
                voiceText.val(noteContent);
                processGenerate(noteContent);
            }
            
        }
    };

    recognition.onstart = function() { 
      $.notify('Voice recognition activated. Try speaking into the microphone.', 'success');
    }

    recognition.onspeechend = function() {
        // start = 0;
        // $('#microphone').click();
        $("#microphone").removeClass('active');
      //$.notify('You were quiet for a while so voice recognition turned itself off.', 'warning');
    }

    recognition.onerror = function(event) {
      if(event.error == 'no-speech') {
        recognition.stop();
        setTimeout(function(){
            start = 0;
            $('#microphone').click();
        }, 400)
        $("#microphone").removeClass('active');
        $.notify('No speech was detected. Try again.', 'error'); 
      };
    }

    /*-----------------------------
          ON OFF buttons and input 
    ------------------------------*/

    $('#microphone').on('click', function(e) {
      if(start === 0){
        $("#microphone").addClass('active');
        start = 1;
        recognition.start();
      }else{
        start = 0;
        $("#microphone").removeClass('active');
        recognition.stop();
      }
    });

    // Sync the text inside the text area with the noteContent variable.
    voiceText.on('input', function() {
      noteContent = $(this).val();
    });
}
// 
window.addEventListener("offline", function() {
  $.notify('Oops! You are offline now!', 'error');
});