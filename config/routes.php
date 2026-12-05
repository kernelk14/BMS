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
