document.addEventListener('DOMContentLoaded', () => {
    const colorBtn = document.getElementById('colorBtn');
    const footer = document.querySelector('footer');
    const bgInput = document.getElementById('bgIndex');
    const colors = ['#0000ff', '#ff0000', '#ffff00', '#d3d3d3'];
    let currentIndex = 0;

    if (colorBtn && footer) {
        colorBtn.addEventListener('click', function(e) {
            e.preventDefault();

            currentIndex = (currentIndex + 1) % colors.length;
            footer.style.backgroundColor = colors[currentIndex];
            
            if (bgInput) {
                bgInput.value = currentIndex;
            }
        });
    }
});


const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        const nameEl = document.getElementById('name');
        const companyEl = document.getElementById('companyName');
        const emailEl = document.getElementById('email');
        const ageEl = document.getElementById('age');
        const messageEl = document.getElementById('message');

        if (!nameEl || !companyEl || !emailEl || !ageEl || !messageEl) {
            console.error("HTMLのID名がJavaScriptと一致していません。");
            return;
        }

        const name = nameEl.value.trim();
        const company = companyEl.value.trim();
        const email = emailEl.value.trim();
        const age = ageEl.value.trim();
        const message = messageEl.value.trim();

        if (name === "" || company === "" || email === "" || age === "" || message === "") {
            alert('すべての項目を正しく入力してください。');
            
            console.log("未入力チェック:", { name, company, email, age, message });
            
            e.preventDefault();
        }
    });
}


const confirmForm = document.querySelector('form[action="send.php"]');
if (confirmForm) {
    confirmForm.addEventListener('submit', function(e) {
        const result = window.confirm('送信してもよろしいですか？');
        
        if (!result) {
            e.preventDefault();
        }
    });
}
//update check