<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Anekadharmamasuk';
$route['404_override'] = 'Anekadharmamasuk/unknown_url';
$route['translate_uri_dashes'] = FALSE;

$route['kasir'] = 'Kasir/index';
$route['bukubank'] = 'Bukubank/index';
$route['Bukubank'] = 'Bukubank/index';
$route['Buku_Bank'] = 'Bukubank/index';

/*
| -------------------------------------------------------------------------
| CMS PUBLIKASI — ubah alias URL di sini
| Controller: Cms (publik) | Cms_admin (admin)
| -------------------------------------------------------------------------
*/
$route['publikasi'] = 'cms/index';
$route['publikasi/berita'] = 'cms/berita';
$route['publikasi/informasi'] = 'cms/informasi';
$route['publikasi/profil'] = 'cms/profil';
$route['publikasi/galeri'] = 'cms/galeri';
$route['publikasi/media-sosial'] = 'cms/media_sosial';
$route['publikasi/cari'] = 'cms/cari';
$route['publikasi/editor/item'] = 'cms/editor_item';
$route['publikasi/editor/save'] = 'cms/editor_save';
$route['publikasi/editor/delete'] = 'cms/editor_delete';
$route['publikasi/editor/gallery-items'] = 'cms/editor_gallery_items';
$route['publikasi/editor/media-embed-items'] = 'cms/editor_media_embed_items';
$route['publikasi/editor/gallery-upload'] = 'cms/editor_gallery_upload';
$route['publikasi/editor/profile'] = 'cms/editor_profile_content';
$route['publikasi/editor/profile-save'] = 'cms/editor_profile_save';
$route['publikasi/editor/profile-document-upload'] = 'cms/editor_profile_document_upload';
$route['publikasi/editor/profile-document-delete'] = 'cms/editor_profile_document_delete';
$route['publikasi/editor/profile-image-upload'] = 'cms/editor_profile_image_upload';
$route['publikasi/kategori/(:any)'] = 'cms/kategori/$1';
$route['publikasi/berita/(:any)'] = 'cms/detail/$1';
$route['publikasi/(:any)'] = 'cms/halaman/$1';

$route['cms-admin'] = 'cms_admin/index';
$route['cms-admin/(:any)'] = 'cms_admin/$1';
$route['cms-admin/(:any)/(:num)'] = 'cms_admin/$1/$2';
