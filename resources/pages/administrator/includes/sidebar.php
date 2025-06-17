<div class="sidebar">
    <ul class="sidebar--items">
        <li>
            <a href="?request_site=home">
                <span class="icon icon-1"><i class="ri-layout-grid-line"></i></span>
                <span class="sidebar--item">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="?request_site=manage-course">
                <span class="icon icon-1"><i class="ri-file-text-line"></i></span>
                <span class="sidebar--item">Manage Courses</span>
            </a>
        </li>
        <li>
            <a href="?request_site=create-venue">
                <span class="icon icon-1"><i class="ri-map-pin-line"></i></span>
                <span class="sidebar--item" style="white-space: nowrap;">Create Venue</span>
            </a>
        </li>
        <li>
            <a href="?request_site=manage-lecture">
                <span class="icon icon-1"><i class="ri-user-line"></i></span>
                <span class="sidebar--item">Manage Lectures</span>
            </a>
        </li>
        <li>
            <a href="?request_site=manage-students">
                <span class="icon icon-1"><i class="ri-user-line"></i></span>
                <span class="sidebar--item">Manage Students</span>
            </a>
        </li>
        <li>
            <a href="?request_site=manage_schedule">
                <span class="icon icon-1"><i class="ri-calendar-line"></i></span>
                <span class="sidebar--item">Manage Schedule</span>
            </a>
        </li>
    </ul>

    <ul class="sidebar--bottom-items">
        <li>
            <a href="#" data-static="true">
                <span class="icon icon-2"><i class="ri-settings-3-line"></i></span>
                <span class="sidebar--item">Settings</span>
            </a>
        </li>
        <li>
            <a href="?request_site=logout">
                <span class="icon icon-2"><i class="ri-logout-box-r-line"></i></span>
                <span class="sidebar--item">Logout</span>
            </a>
        </li>
    </ul>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        const currentPage = urlParams.get('request_site') || 'home';

        const links = document.querySelectorAll('.sidebar a');
        links.forEach(link => {
            const isStatic = link.hasAttribute('data-static');
            const linkHref = new URL(link.href, window.location.origin).searchParams.get('request_site');

            if (!isStatic && linkHref === currentPage) {
                link.classList.add('active-link');
            } else {
                link.classList.remove('active-link');
            }
        });
    });
</script>

<style>
    .active-link {
        background-color: #007bff;
        color: white;
    }
</style>
