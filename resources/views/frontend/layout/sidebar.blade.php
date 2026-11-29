<div class="flex-shrink-0 sidebar shadow-lg">
    <div class="d-flex p-3 justify-content-between align-items-center py-3 px-3 bg-white m-0 border-bottom">
        <h6 class="m-0 text-secondary fw-semibold">القائمة</h6>
        <button class="btn btn-light rounded p-2" id="sidebar-close"
            style="width: 32px; height: 32px; background-color: #f1f5f9;">
            <i class="fa-solid fa-close fs-6"></i>
        </button>
    </div>

    <ul class="list-unstyled w-100 m-0">
        <li class="border-bottom">
            <a href="/" class="d-flex align-items-center p-3 text-decoration-none text-dark hover-bg-light">
                <img src="{{ asset('frontend/assets/images/sidebar/healthmenu-icon.svg') }}" alt="التأمين الصحي"
                    width="24" height="24" class="me-3">
                <h6 class="m-0 fw-normal">التأمين الطبي للمنشأت</h6>
            </a>
        </li>

        <li class="border-bottom">
            <a href="{{ route('question') }}"
                class="d-flex align-items-center p-3 text-decoration-none text-dark hover-bg-light">
                <img src="{{ asset('frontend/assets/images/sidebar/faq.svg') }}" alt="الأسئلة الشائعة" width="24"
                    height="24" class="me-3">
                <h6 class="m-0 fw-normal">الاسئله المتكرره</h6>
            </a>
        </li>

        <li class="border-bottom">
            <a href="/" class="d-flex align-items-center p-3 text-decoration-none text-dark hover-bg-light">
                <img src="{{ asset('frontend/assets/images/sidebar/contactmenu-icon.svg') }}" alt="اتصل بنا"
                    width="24" height="24" class="me-3">
                <h6 class="m-0 fw-normal">تواصل معنا</h6>
            </a>
        </li>
    </ul>
</div>

<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }

    .sidebar {
        transition: transform 0.3s ease-in-out;
    }
</style>
