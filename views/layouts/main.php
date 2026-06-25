<?php
use yii\helpers\Html;
use yii\helpers\Url;
$user = Yii::$app->user->identity;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> · Склад</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-hover: #3050d0;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-bg: #f9fafb;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-light: #eef2f6;
            --shadow-sm: 0 4px 6px -2px rgba(0,0,0,0.03), 0 2px 4px -1px rgba(0,0,0,0.02);
            --shadow-md: 0 12px 20px -8px rgba(0,0,0,0.06), 0 4px 8px -2px rgba(0,0,0,0.02);
            --radius-card: 20px;
            --radius-btn: 14px;
            --transition: all 0.2s ease;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--gray-bg);
            color: var(--text-main);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            letter-spacing: -0.02em;
        }
        .navbar {
            background: var(--card-bg);
            box-shadow: var(--shadow-sm);
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-light);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary) !important;
        }
        .sidebar {
            background: var(--card-bg);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-md);
            padding: 1.5rem 0.5rem;
            margin-top: 1.5rem;
            border: 1px solid var(--border-light);
        }
        .nav-link {
            color: var(--text-muted);
            padding: 0.8rem 1.2rem;
            margin: 0.2rem 0.5rem;
            border-radius: 14px;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }
        .nav-link i {
            font-size: 1.25rem;
            width: 28px;
            margin-right: 12px;
        }
        .nav-link:hover, .nav-link.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 6px 12px -4px rgba(67, 97, 238, 0.2);
        }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-light);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }
        .table thead th {
            background: #f8fafc;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-light);
        }
        .table tbody td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .btn {
            border-radius: var(--radius-btn);
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
            border: none;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 8px 16px -4px rgba(67, 97, 238, 0.25);
        }
        .btn-success {
            background: var(--success);
        }
        .btn-warning {
            background: var(--warning);
            color: white;
        }
        .form-control, .form-select {
            border-radius: 14px;
            border: 1px solid var(--border-light);
            padding: 0.7rem 1rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        @media (max-width: 992px) {
            .sidebar {
                margin-bottom: 1.5rem;
            }
        }
    </style>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?php if (!Yii::$app->user->isGuest): ?>
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="<?= Url::to(['site/index']) ?>">
            <i class="bi bi-box-seam me-2"></i>Складской учёт
        </a>
        <div class="d-flex align-items-center ms-auto">
            <div class="d-flex align-items-center me-3">
                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                    <i class="bi bi-person-fill text-primary"></i>
                </div>
                <div>
                    <div class="fw-semibold"><?= Html::encode($user->getDisplayName()) ?></div>
                    <span class="badge bg-secondary"><?= $user->role ?></span>
                </div>
            </div>
            <a href="<?= Url::to(['auth/logout']) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">
        <nav class="col-lg-2 d-none d-lg-block">
            <div class="sidebar">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="<?= Url::to(['site/index']) ?>" class="nav-link <?= Yii::$app->controller->id == 'site' ? 'active' : '' ?>">
                            <i class="bi bi-grid-1x2"></i> Дашборд
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= Url::to(['product/index']) ?>" class="nav-link <?= Yii::$app->controller->id == 'product' ? 'active' : '' ?>">
                            <i class="bi bi-box"></i> Товары
                        </a>
                    </li>
                    <?php if ($user->isWorker()): ?>
                    <li class="nav-item">
                        <a href="<?= Url::to(['incoming/create']) ?>" class="nav-link <?= Yii::$app->controller->id == 'incoming' ? 'active' : '' ?>">
                            <i class="bi bi-arrow-down-circle"></i> Приход
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= Url::to(['outgoing/create']) ?>" class="nav-link <?= Yii::$app->controller->id == 'outgoing' ? 'active' : '' ?>">
                            <i class="bi bi-arrow-up-circle"></i> Расход
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a href="<?= Url::to(['log/index']) ?>" class="nav-link <?= Yii::$app->controller->id == 'log' ? 'active' : '' ?>">
                            <i class="bi bi-clock-history"></i> Журнал
                        </a>
                    </li>
                    <?php if ($user->isAdmin()): ?>
                    <li class="nav-item mt-3 pt-3 border-top">
                        <small class="text-muted ms-3 text-uppercase fw-semibold" style="font-size: 0.7rem;">Администрирование</small>
                    </li>
                    <li class="nav-item">
                        <a href="<?= Url::to(['user/index']) ?>" class="nav-link <?= Yii::$app->controller->id == 'user' ? 'active' : '' ?>">
                            <i class="bi bi-people"></i> Пользователи
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>

        <div class="col-12 d-lg-none mb-3">
            <div class="dropdown">
                <button class="btn btn-outline-secondary w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-list"></i> Меню
                </button>
                <ul class="dropdown-menu w-100 p-2 shadow-lg border-0 rounded-3">
                    <li><a class="dropdown-item py-2" href="<?= Url::to(['site/index']) ?>"><i class="bi bi-grid-1x2 me-2"></i>Дашборд</a></li>
                    <li><a class="dropdown-item py-2" href="<?= Url::to(['product/index']) ?>"><i class="bi bi-box me-2"></i>Товары</a></li>
                    <?php if ($user->isWorker()): ?>
                    <li><a class="dropdown-item py-2" href="<?= Url::to(['incoming/create']) ?>"><i class="bi bi-arrow-down-circle me-2"></i>Приход</a></li>
                    <li><a class="dropdown-item py-2" href="<?= Url::to(['outgoing/create']) ?>"><i class="bi bi-arrow-up-circle me-2"></i>Расход</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item py-2" href="<?= Url::to(['log/index']) ?>"><i class="bi bi-clock-history me-2"></i>Журнал</a></li>
                    <?php if ($user->isAdmin()): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2" href="<?= Url::to(['user/index']) ?>"><i class="bi bi-people me-2"></i>Пользователи</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <main class="col-lg-10 py-4">
            <?= $content ?>
        </main>
    </div>
</div>
<?php else: ?>
    <?= $content ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
<!-- Toast контейнер -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

<script>
// Функция показа уведомления
function showToast(message, type = 'success') {
    const container = document.querySelector('.toast-container');
    const toastId = 'toast-' + Date.now();
    
    const bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0 mb-2" role="alert">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    <i class="bi bi-${icon} me-2 fs-5"></i>
                    <span>${message}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', toastHTML);
    
    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
    
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}
</script>
</html>
<?php $this->endPage() ?>