// $(function () {

//     "use strict";



//     //crea elemento
//     const video = document.getElementById("video");

//     //nuestro camvas
//     const canvasElement = document.getElementById("qr-canvas");
//     const canvas = canvasElement.getContext("2d");

//     //div donde llegara nuestro canvas
//     const btnScanQR = document.getElementById("btn-scan-qr");

//     //lectura desactivada
//     let scanning = false;


//     //funcion para encender la camara
//     function encenderCamara() {
//         // navigator.mediaDevices
//         //     .getUserMedia({ video: { facingMode: "environment" } })
//         //     .then(function (stream) {
//         //         scanning = true;
//         //         btnScanQR.hidden = true;
//         //         canvasElement.hidden = false;
//         //         video.setAttribute("playsinline", true); // required to tell iOS safari we don't want fullscreen
//         //         video.srcObject = stream;
//         //         video.play();
//         //         tick();
//         //         scan();
//         //     });

//         let constraints = {
//             video: {
//                 width: 300,
//                 height: 300
//             }
//         };

//             navigator.mediaDevices
//             .getUserMedia(constraints)
//                 .then(function (mediaStream) {
//                     video.srcObject = mediaStream;
//                     video.onloadedmetadata = function (e) {
//                         scanning = true;
//                         btnScanQR.hidden = true;
//                         canvasElement.hidden = false;
//                         video.setAttribute("playsinline", true); // required to tell iOS safari we don't want fullscreen
//                         video.srcObject = stream;
//                         video.play();
//                         tick();
//                         scan();
//                         // video.play();
//                         // $("#video").removeClass("placeholder");
//                     };
//                     console.log("entro");
//                 })
//                 .catch(function (err) {
//                     console.log(err.name + ": " + err.message);
//                 });

//     };

//     //funciones para levantar las funiones de encendido de la camara
//     function tick() {
//         canvasElement.height = video.videoHeight;
//         canvasElement.width = video.videoWidth;
//         canvas.drawImage(video, 0, 0, canvasElement.width, canvasElement.height);

//         scanning && requestAnimationFrame(tick);
//     }

//     function scan() {
//         try {
//             qrcode.decode();
//         } catch (e) {
//             setTimeout(scan, 300);
//         }
//     }

//     //apagara la camara
//     const cerrarCamara = () => {
//         video.srcObject.getTracks().forEach((track) => {
//             track.stop();
//         });
//         canvasElement.hidden = true;
//         btnScanQR.hidden = false;
//     };

//     const activarSonido = () => {
//         var audio = document.getElementById('audioScaner');
//         audio.play();
//     }

//     //callback cuando termina de leer el codigo QR
//     qrcode.callback = (respuesta) => {
//         if (respuesta) {
//             //console.log(respuesta);
//             Swal.fire(respuesta)
//             activarSonido();
//             //encenderCamara();
//             cerrarCamara();

//         }
//     };
//     //evento para mostrar la camara sin el boton
//         // encenderCamara();




//     $("#encender")
//         .click(function () {
//             encenderCamara();
//         });



// })


function onScanSuccess(decodedText, decodedResult) {
    // handle the scanned code as you like, for example:
    console.log(`Code matched = ${decodedText}`, decodedResult);
  }

  function onScanFailure(error) {
    // handle scan failure, usually better to ignore and keep scanning.
    // for example:
    console.warn(`Code scan error = ${error}`);
  }

  let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    { fps: 10, qrbox: {width: 250, height: 250} },
    /* verbose= */ false);
  html5QrcodeScanner.render(onScanSuccess, onScanFailure);
