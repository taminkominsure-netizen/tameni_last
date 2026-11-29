// التحقق من وجود عناصر Sidebar قبل إضافة event listeners
let sidebarClose = document.getElementById('sidebar-close');
let sidebarOpen = document.getElementById('sidebar-open');
let sidebar = document.querySelector('.sidebar');

if (sidebarOpen && sidebarClose && sidebar) {
    sidebarOpen.addEventListener('click', function() {
        sidebar.style.display = 'block';
    });

    sidebarClose.addEventListener('click', function() {
        sidebar.style.display = 'none';
    });
}

// التحقق من وجود عناصر Tabs قبل إضافة event listeners
let tapcontant = document.querySelectorAll(".tab-contant");
let taptitel = document.querySelectorAll(".tab-titel");

if (taptitel.length > 0 && tapcontant.length > 0) {
    taptitel.forEach(function(item) {
        item.addEventListener("click", function() {
            removeActive(taptitel);

            item.classList.add("activee");
            item.classList.remove("border");
            let dataId = item.dataset.id;
            removeActive(tapcontant);

            let targetElement = document.getElementById(dataId);
            if (targetElement) {
                targetElement.classList.add("activee");
            }
        });
    });

    function removeActive(items) {
        items.forEach(function(element) {
            element.classList.remove("activee");
            element.classList.add("border");
        });
    }
}

