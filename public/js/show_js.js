const paragraph = document.getElementById('paragraph');
const btn1 = document.getElementById('btn1');
const btn2 = document.getElementById('btn2');

let firstButtonClick = false;

btn1.addEventListener('click', function () {
    firstButtonClick = true;
});

btn2.addEventListener('click', function () {
    if (!firstButtonClick) {
        return;
    }

    paragraph.classList.toggle('hidden');

    firstButtonClick = false;
});
