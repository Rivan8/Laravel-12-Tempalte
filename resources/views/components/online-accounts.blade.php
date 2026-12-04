<details class="online-accounts" x-data="onlineAccounts" data-online-users="{{ route('admin.online-users', absolute: false) }}">
    <summary>
        <span><i class="ni ni-single-02" aria-hidden="true"></i> Sedang online</span>
        <span class="online-accounts__count" role="status" x-text="countLabel">Memuat…</span>
    </summary>
    <div class="online-accounts__body">
        <label for="online-account-search">Cari nama</label>
        <input id="online-account-search" type="search" class="form-control" autocomplete="off" x-model="search">
        <p class="online-accounts__message" x-text="message"></p>
        <ul aria-label="Akun yang sedang online">
            <template x-for="user in matches" :key="user.id">
                <li>
                    <span><strong x-text="user.name"></strong><small x-text="user.role"></small></span>
                    <small x-text="lastSeenLabel(user)"></small>
                </li>
            </template>
        </ul>
    </div>
</details>
