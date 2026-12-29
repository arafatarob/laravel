import QRCode from 'qrcode';

const receipt = document.querySelector('#receipt');
const canvas = document.querySelector('#receipt-qr');
if (receipt && canvas) {
    QRCode.toCanvas(canvas, receipt.dataset.verifyUrl, {
        width: 120,
        margin: 1,
        errorCorrectionLevel: 'M',
    }).catch((error) => {
        console.error('Unable to generate receipt verification QR code.', error);
    });
}
