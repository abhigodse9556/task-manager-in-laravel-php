<div id="guest-profile-overlay" class="profile-overlay"></div>

<aside id="guest-profile-sidebar" class="profile-sidebar">

    <div class="profile-sidebar-header">
        <h2>Guest Profile</h2>

        <x-button
            type="button"
            id="guest-profile-close"
            class="profile-close"
            aria-label="Close profile">
            &times;
        </x-button>
    </div>

    <div class="profile-update-success">
        <span id="guest-profile-success-message" class="profile-success-message"></span>
    </div>

    <div id="guest-profile-view" class="profile-sidebar-content">


        <div class="profile-section">

            <x-button type="button" class="profile-action" id="delete-account-button" onclick="window.location.href='/guest/tasks/bin'">
                Trashed Tasks
            </x-button>
        </div>

    </div>


    <form method="POST" action="{{ route('logout') }}" class="hidden fixed bottom-0 right-0 p-4 border-t border-gray-200 w-full flex justify-end">
        @csrf

        <x-button class="button btn-danger" type="submit">
            <x-heroicon-c-arrow-left-start-on-rectangle class="h-8 w-8" />
        </x-button>
    </form>

</aside>