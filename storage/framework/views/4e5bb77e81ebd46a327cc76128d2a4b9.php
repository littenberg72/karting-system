

<?php $__env->startSection('title', 'Регистрация'); ?>

<?php $__env->startSection('content'); ?>
	<section class="auth-wrap">
		<div class="auth-card">
			<div class="eyebrow">JOIN THE GRID</div>
			<h1>ТВОЙ ПЕРВЫЙ <span>СТАРТ.</span></h1>

			<form method="POST" action="<?php echo e(route('register.store')); ?>">
				<?php echo csrf_field(); ?>

				<div class="mb-3">
					<label class="form-label">Имя и фамилия</label>
					<input class="form-control" name="name" value="<?php echo e(old('name')); ?>" required>
				</div>

				<div class="mb-3">
					<label class="form-label">Электронная почта</label>
					<input class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" required>
				</div>

				<div class="mb-3">
					<label class="form-label">Телефон</label>
					<input class="form-control" name="phone" value="<?php echo e(old('phone')); ?>">
				</div>

				<div class="mb-3">
					<label class="form-label">Пароль</label>
					<input class="form-control" type="password" name="password" required minlength="8">
				</div>

				<div class="mb-4">
					<label class="form-label">Повторите пароль</label>
					<input class="form-control" type="password" name="password_confirmation" required>
				</div>

				<button class="btn btn-accent btn-lg w-100">Создать аккаунт</button>
			</form>

			<p class="auth-bottom">
				Уже зарегистрированы?
				<a href="<?php echo e(route('login')); ?>">Войти</a>
			</p>
		</div>
	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\staros\OSPanel\domains\karting-system\resources\views/auth/register.blade.php ENDPATH**/ ?>