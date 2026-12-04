

<?php $__env->startSection('title', 'Тарифы'); ?>

<?php $__env->startSection('content'); ?>
	<section class="page-hero">
		<div class="container">
			<div class="eyebrow">PRICING / 02</div>
			<h1>ВЫБЕРИ СВОЙ <span>РИТМ.</span></h1>
			<p>Подходящий формат для первого знакомства с трассой и полноценной гонки.</p>
		</div>
	</section>

	<section class="section-pad">
		<div class="container">
			<div class="row g-4">
				<?php $__empty_1 = true; $__currentLoopData = $tariffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $tariff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
					<div class="col-md-4">
						<article class="price-card h-100">
							<div class="eyebrow mt-4">SESSION 0<?php echo e($i + 1); ?></div>
							<h3><?php echo e($tariff->name); ?></h3>
							<p><?php echo e($tariff->description); ?></p>
							<div class="price">
								<?php echo e(number_format($tariff->price, 0, ',', ' ')); ?> ₽
								<small>/ <?php echo e($tariff->duration); ?> мин.</small>
							</div>

							<a class="btn btn-accent w-100 mt-3" href="<?php echo e(auth()->check() ? route('booking.create') : route('register')); ?>">
								Забронировать
							</a>
						</article>
					</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
					<p>Активных тарифов пока нет.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\staros\OSPanel\domains\karting-system\resources\views/public/tariffs.blade.php ENDPATH**/ ?>