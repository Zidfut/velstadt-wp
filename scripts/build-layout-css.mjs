import { existsSync, readFileSync, writeFileSync } from 'node:fs';

const sourceDir = new URL('../assets/css/modules/', import.meta.url);
const outputDir = new URL('../assets/css/', import.meta.url);
const check = process.argv.includes('--check');

// This order preserves the cascade of the original stylesheet.
const sharedModules = [
	'base/tokens.css',
	'base/fonts.css',
	'base/animations.css',
	'base/layout.css',
	'components/button.css',
	'components/arrow-link.css',
	'components/section.css',
	'components/header.css',
	'components/footer.css',
	'sections/subscribe.css',
	'components/author-initials.css',
	'components/form.css',
	'components/resources-section.css',
	'sections/faq.css',
	'components/page-header.css',
	'components/breadcrumbs.css',
	'components/reading-toc.css',
	'components/heading-eyebrow.css',
	'components/report-cards.css',
	'components/report-card-overrides.css',
];

const bundles = {
	'styles.css': sharedModules,
	'blocks.css': [
		'blocks/layout.css',
		'blocks/code.css',
		'blocks/media.css',
		'blocks/table.css',
		'blocks/core-table.css',
		'blocks/core-video.css',
		'blocks/key-takeaways.css',
		'blocks/details.css',
		'blocks/report-key-findings.css',
		'blocks/points.css',
		'blocks/action-rows.css',
		'blocks/heading-card.css',
		'blocks/quote.css',
		'blocks/note.css',
		'blocks/metrics.css',
		'blocks/faq.css',
		'blocks/sources.css',
		'blocks/related-reading.css',
		'blocks/download.css',
		'blocks/share.css',
		'components/author.css',
	],
	'home.css': [
		'sections/hero.css',
		'sections/partners.css',
		'sections/blog.css',
		'sections/awards.css',
		'sections/advantages.css',
		'sections/services.css',
		'sections/phantom.css',
		'sections/security.css',
	],
	'home-services.css': [
		'sections/cta.css',
		'sections/resources.css',
		'sections/customer.css',
		'sections/expertise.css',
		'sections/about.css',
	],
	'contact.css': ['pages/contact.css'],
	'active-incident.css': ['pages/active-incident.css'],
	'blog.css': [
		'pages/blog.css',
		'sections/reports.css',
	],
	'content.css': ['pages/content.css'],
	'reports.css': ['pages/reports.css'],
	'report.css': ['pages/report.css'],
	'ransomware.css': ['pages/ransomware-catalog.css'],
	'ransomware-profile.css': ['pages/ransomware-profile.css'],
	'article.css': [
		'pages/post.css',
		'components/article-audio.css',
		'sections/related-posts.css',
	],
	'services.css': [
		'sections/services-hero.css',
		'sections/challenge.css',
		'sections/testing.css',
		'sections/media.css',
		'sections/timeline.css',
	],
	'awards.css': [
		'sections/awards-cards.css',
		'sections/feedback.css',
		'sections/ranking.css',
		'sections/ranking-visibility.css',
	],
};

for (const [filename, modules] of Object.entries(bundles)) {
	const output = new URL(filename, outputDir);
	const stylesheet = Buffer.concat(
		modules.map((module) => readFileSync(new URL(module, sourceDir)))
	);
	const current = existsSync(output) ? readFileSync(output) : undefined;

	if (current?.equals(stylesheet)) {
		console.log(`assets/css/${filename} is up to date.`);
	} else if (check) {
		console.error(`assets/css/${filename} is out of date. Run npm run build:layout-css.`);
		process.exitCode = 1;
	} else {
		writeFileSync(output, stylesheet);
		console.log(`Built assets/css/${filename}.`);
	}
}
