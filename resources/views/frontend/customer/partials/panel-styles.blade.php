<style>
    .customer-panel-container {
        --customer-primary: #0b9c82;
        --customer-primary-dark: #087c69;
        --customer-text: #242a2e;
        --customer-muted: #737b80;
        --customer-border: #e8edef;
        color: var(--customer-text);
    }

    .customer-sidebar,
    .customer-content,
    .customer-card {
        background: #fff;
        border: 1px solid var(--customer-border);
        border-radius: 14px;
        box-shadow: 0 8px 26px rgba(30, 50, 60, .045);
    }

    .customer-sidebar {
        position: sticky;
        top: 20px;
        overflow: hidden;
    }

    .customer-profile {
        padding: 28px 20px 22px;
        text-align: center;
        border-bottom: 1px solid var(--customer-border);
    }

    .profile-avatar {
        display: grid;
        place-items: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #e5f5f1;
        color: var(--customer-primary-dark);
        font-size: 26px;
        font-weight: 700;
    }

    .customer-profile h2 {
        margin: 0;
        color: var(--customer-text);
        font-size: 17px;
        font-weight: 700;
    }

    .customer-profile p {
        margin: 5px 0 0;
        color: var(--customer-muted);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .customer-menu {
        display: grid;
        gap: 5px;
        padding: 14px;
    }

    .customer-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 44px;
        padding: 10px 12px;
        border-radius: 9px;
        color: #505a60;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .15s ease, color .15s ease;
    }

    .customer-menu-item i {
        width: 18px;
        color: #849097;
        text-align: center;
    }

    .customer-menu-item:hover,
    .customer-menu-item.active {
        background: #eaf7f4;
        color: var(--customer-primary-dark);
    }

    .customer-menu-item.active i,
    .customer-menu-item:hover i {
        color: var(--customer-primary-dark);
    }

    .customer-menu-item.logout-btn {
        color: #bb3d46;
    }

    .customer-menu-item.logout-btn i {
        color: inherit;
    }

    .customer-content {
        min-height: 420px;
        padding: 26px;
    }

    .customer-page-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .customer-page-heading h1,
    .customer-card h2 {
        margin: 0;
        color: var(--customer-text);
        font-size: 22px;
        font-weight: 700;
    }

    .customer-page-heading p {
        margin: 6px 0 0;
        color: var(--customer-muted);
        font-size: 14px;
    }

    .customer-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .customer-stat {
        padding: 18px;
        border: 1px solid var(--customer-border);
        border-radius: 12px;
        background: #fff;
    }

    .customer-stat span {
        display: block;
        color: var(--customer-muted);
        font-size: 13px;
    }

    .customer-stat strong {
        display: block;
        margin-top: 7px;
        color: var(--customer-text);
        font-size: 25px;
        line-height: 1.2;
    }

    .customer-card {
        padding: 22px;
        box-shadow: none;
    }

    .customer-card + .customer-card {
        margin-top: 18px;
    }

    .customer-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .customer-card-header h2 {
        font-size: 17px;
    }

    .customer-card-header a,
    .customer-link {
        color: var(--customer-primary-dark);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .customer-order-table {
        min-width: 700px;
        margin-bottom: 0;
        vertical-align: middle;
    }

    .customer-order-table thead th {
        padding: 12px;
        border-bottom-color: var(--customer-border);
        color: var(--customer-muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .customer-order-table tbody td {
        padding: 14px 12px;
        border-bottom-color: #f0f2f3;
        color: var(--customer-text);
        font-size: 13px;
    }

    .customer-order-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }

    .customer-order-tabs .btn {
        border-radius: 20px;
    }

    .customer-form label {
        margin-bottom: 7px;
        color: #4c565b;
        font-size: 13px;
        font-weight: 600;
    }

    .customer-form .form-control {
        min-height: 44px;
        border-color: #dfe5e7;
        border-radius: 8px;
        box-shadow: none;
    }

    .customer-form .form-control:focus {
        border-color: var(--customer-primary);
        box-shadow: 0 0 0 3px rgba(11, 156, 130, .12);
    }

    .customer-primary-btn {
        border-color: var(--customer-primary);
        border-radius: 8px;
        background: var(--customer-primary);
        color: #fff;
        font-weight: 600;
    }

    .customer-primary-btn:hover {
        border-color: var(--customer-primary-dark);
        background: var(--customer-primary-dark);
        color: #fff;
    }

    .customer-invoice {
        max-width: 900px;
        margin: 40px auto;
        padding: 34px;
        background: #fff;
        border: 1px solid var(--customer-border);
        border-radius: 12px;
    }

    .customer-invoice h1 {
        margin: 0;
        font-size: 25px;
    }

    .customer-invoice-meta {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 18px;
        margin: 24px 0;
        padding: 18px 0;
        border-top: 1px solid var(--customer-border);
        border-bottom: 1px solid var(--customer-border);
    }

    @media (max-width: 991.98px) {
        .customer-sidebar {
            position: static;
        }

        .customer-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .customer-panel-container {
            padding-top: 22px !important;
            padding-bottom: 22px !important;
        }

        .customer-content {
            min-height: 0;
            padding: 16px;
        }

        .customer-page-heading h1 {
            font-size: 20px;
        }

        .customer-stats {
            gap: 10px;
        }

        .customer-stat {
            padding: 14px;
        }

        .customer-stat strong {
            font-size: 22px;
        }

        .customer-card {
            padding: 16px;
        }

        .customer-invoice {
            margin: 20px auto;
            padding: 18px;
        }
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .customer-invoice,
        .customer-invoice * {
            visibility: visible;
        }

        .customer-invoice {
            position: absolute;
            inset: 0;
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0;
            border: 0;
            box-shadow: none;
        }

        .customer-invoice-actions {
            display: none !important;
        }
    }
</style>
