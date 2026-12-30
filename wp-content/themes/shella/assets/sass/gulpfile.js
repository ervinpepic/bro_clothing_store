var gulp			= require('gulp'),
	sass			= require('gulp-sass');

gulp.task('scss', function() {
	return gulp.src(
		'scss/*.scss',
		'!scss/{back-end-customizer/*.scss}',
		'!scss/{back-end-gutenberg/*.scss}',
		'!scss/{back-end-widgets/*.scss}',
		'!scss/{back-end-metaboxes/*.scss}',
		'!scss/{back-end-vc/*.scss}',
		'!scss/{woocommerce/*.scss}'
	)
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../css'))
});

gulp.task('customizer', function() {
	return gulp.src('scss/back-end-customizer/*.scss')
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../../admin/css'))
});

gulp.task('gutenberg', function() {
	return gulp.src('scss/back-end-gutenberg/*.scss')
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../../admin/css'))
});

gulp.task('widgets', function() {
	return gulp.src('scss/back-end-widgets/*.scss')
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../../admin/css'))
});

gulp.task('metaboxes', function() {
	return gulp.src('scss/back-end-metaboxes/*.scss')
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../../admin/css'))
});

gulp.task('vc', function() {
	return gulp.src('scss/back-end-vc/*.scss')
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../../admin/css'))
});

gulp.task('woo', function() {
	return gulp.src('scss/woocommerce/*.scss')
	.pipe(sass().on('error', sass.logError))
	.pipe(gulp.dest('../../woocommerce/assets/css'))
});

gulp.task('watch', function() {
	gulp.watch('scss/**/*.scss', gulp.series('scss', 'customizer', 'gutenberg', 'widgets', 'metaboxes', 'vc', 'woo'));
});