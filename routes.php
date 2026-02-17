<?php
// Public routes
$router->get('/', 'HomeController@index');
$router->get('/about', 'HomeController@about');
$router->get('/programs', 'HomeController@programs');
$router->get('/impact', 'HomeController@impact');
$router->get('/blog', 'HomeController@blog');
$router->get('/blog/{slug}', 'HomeController@blogPost');
$router->get('/contact', 'HomeController@contact');
$router->post('/contact', 'HomeController@contactSubmit');
$router->get('/donate', 'HomeController@donate');

// Auth routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

// Admin routes (protected by middleware in controllers)
$router->get('/admin', 'AdminController@dashboard');
$router->get('/admin/users', 'AdminController@users');
$router->get('/admin/hero-slides', 'AdminController@heroSlides');
$router->get('/admin/hero-slides/add', 'AdminController@addHeroSlide');
$router->post('/admin/hero-slides/add', 'AdminController@addHeroSlide');
$router->get('/admin/hero-slides/edit/{id}', 'AdminController@editHeroSlide');
$router->post('/admin/hero-slides/edit/{id}', 'AdminController@editHeroSlide');
$router->get('/admin/hero-slides/delete/{id}', 'AdminController@deleteHeroSlide');
$router->get('/admin/cases', 'AdminController@cases');
$router->get('/admin/cases/add', 'AdminController@addCase');
$router->post('/admin/cases/add', 'AdminController@addCase');
$router->get('/admin/cases/edit/{id}', 'AdminController@editCase');
$router->post('/admin/cases/edit/{id}', 'AdminController@editCase');
$router->get('/admin/cases/delete/{id}', 'AdminController@deleteCase');
$router->get('/admin/cases/export', 'AdminController@exportCases');
$router->get('/admin/programs', 'AdminController@programs');
$router->get('/admin/programs/add', 'AdminController@addProgram');
$router->post('/admin/programs/add', 'AdminController@addProgram');
$router->get('/admin/programs/edit/{id}', 'AdminController@editProgram');
$router->post('/admin/programs/edit/{id}', 'AdminController@editProgram');
$router->get('/admin/programs/delete/{id}', 'AdminController@deleteProgram');
$router->get('/admin/blog', 'AdminController@blog');
$router->get('/admin/blog/add', 'AdminController@addBlogPost');
$router->post('/admin/blog/add', 'AdminController@addBlogPost');
$router->get('/admin/blog/edit/{id}', 'AdminController@editBlogPost');
$router->post('/admin/blog/edit/{id}', 'AdminController@editBlogPost');
$router->get('/admin/blog/delete/{id}', 'AdminController@deleteBlogPost');
$router->get('/admin/donations', 'AdminController@donations');
$router->get('/admin/donations/add', 'AdminController@addDonation');
$router->post('/admin/donations/add', 'AdminController@addDonation');
$router->get('/admin/donations/edit/{id}', 'AdminController@editDonation');
$router->post('/admin/donations/edit/{id}', 'AdminController@editDonation');
$router->get('/admin/donations/delete/{id}', 'AdminController@deleteDonation');
$router->get('/admin/donations/export', 'AdminController@exportDonations');
$router->get('/admin/impact', 'AdminController@impactMetrics');
$router->get('/admin/impact/add', 'AdminController@addImpactMetric');
$router->post('/admin/impact/add', 'AdminController@addImpactMetric');
$router->get('/admin/impact/edit/{id}', 'AdminController@editImpactMetric');
$router->post('/admin/impact/edit/{id}', 'AdminController@editImpactMetric');
$router->get('/admin/impact/delete/{id}', 'AdminController@deleteImpactMetric');
$router->get('/admin/impact/export', 'AdminController@exportImpact');
$router->get('/admin/contact-messages', 'AdminController@contactMessages');
$router->get('/admin/contact-messages/view/{id}', 'AdminController@viewContactMessage');
$router->get('/admin/contact-messages/delete/{id}', 'AdminController@deleteContactMessage');
$router->get('/admin/partners', 'AdminController@partners');
$router->get('/admin/partners/add', 'AdminController@addPartner');
$router->post('/admin/partners/add', 'AdminController@addPartner');
$router->get('/admin/partners/edit/{id}', 'AdminController@editPartner');
$router->post('/admin/partners/edit/{id}', 'AdminController@editPartner');
$router->get('/admin/partners/delete/{id}', 'AdminController@deletePartner');
$router->get('/admin/pages', 'AdminController@pages');
$router->get('/admin/pages/edit/{id}', 'AdminController@editPage');
$router->post('/admin/pages/edit/{id}', 'AdminController@editPage');
$router->get('/admin/audit-logs', 'AdminController@auditLogs');

// 404 handler
$router->setNotFound(function() {
    http_response_code(404);
    echo "404 - Page Not Found";
});
