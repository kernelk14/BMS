<?php
get('/', 'AuthController@login', 'login');
post('/login', 'AuthController@authenticate', 'login.attempt');
get('/logout', 'AuthController@logout', 'logout');

get('/home', 'HomeController@index', 'home');

get('/household/create', 'HouseholdController@create', 'household.create');
post('/household/store', 'HouseholdController@store', 'household.store');
get('/household/list', 'HouseholdController@list_household', 'household.list');
get('/household/show/{id}', 'HouseholdController@show', 'household.show');
get('/household/edit/{id}', 'HouseholdController@edit', 'household.edit');
post('/household/update/{id}', 'HouseholdController@update', 'household.update');
post('/household/delete/{id}', 'HouseholdController@destroy', 'household.destroy');
get('/household/print/{id}', 'HouseholdController@print_view', 'household.print');

get('/residents', 'ResidentController@index', 'residents.index');

get('/alerts', 'AlertController@index', 'alerts.index');
post('/alerts/snapshot', 'AlertController@snapshot', 'alerts.snapshot');

get('/cases', 'CaseController@index', 'cases.index');
post('/cases/generate', 'CaseController@generate', 'cases.generate');
post('/cases/update/{id}', 'CaseController@update', 'cases.update');

get('/data-quality', 'QualityController@index', 'quality.index');
post('/data-quality/scan', 'QualityController@scan', 'quality.scan');
post('/data-quality/resolve/{id}', 'QualityController@resolve', 'quality.resolve');
post('/data-quality/reopen/{id}', 'QualityController@reopen', 'quality.reopen');

get('/followups', 'FollowupController@index', 'followups.index');
get('/followups/create', 'FollowupController@create', 'followups.create');
post('/followups/store', 'FollowupController@store', 'followups.store');
post('/followups/done/{id}', 'FollowupController@done', 'followups.done');

get('/certificates', 'CertificateController@index', 'certificates.index');
get('/certificates/create', 'CertificateController@create', 'certificates.create');
post('/certificates/store', 'CertificateController@store', 'certificates.store');
get('/certificates/show/{id}', 'CertificateController@show', 'certificates.show');
get('/certificates/print/{id}', 'CertificateController@print_view', 'certificates.print');
