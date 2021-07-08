/**
 * @license Copyright (c) 2003-2019, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see https://ckeditor.com/legal/ckeditor-oss-license
 */

// CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
// };

// get token
var token = $('meta[name="csrf-token"]').attr('content')
// console.log(token)

CKEDITOR.editorConfig = function( config ) {
	config.toolbarGroups = [
		{ name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
		{ name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
		{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
		{ name: 'forms', groups: [ 'forms' ] },
		'/',
		{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
		{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
		{ name: 'links', groups: [ 'links' ] },
		{ name: 'insert', groups: [ 'insert' ] },
		'/',
		{ name: 'styles', groups: [ 'styles' ] },
		{ name: 'colors', groups: [ 'colors' ] },
		{ name: 'tools', groups: [ 'tools' ] },
		{ name: 'others', groups: [ 'others' ] },
		{ name: 'about', groups: [ 'about' ] }
	];

    config.imageResize.maxWidth = 800;
    config.imageResize.maxHeight = 800;


	config.removeButtons = 'Flash,About,NewPage,Save,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,CopyFormatting,RemoveFormat,CreateDiv';
	config.extraPlugins = 'embed,embedbase';
	config.embed_provider = '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}'

	config.filebrowserUploadUrl = "/backsite/ckeditor/upload-image?_token="+token;
	config.filebrowserUploadMethod = 'form';

	// config.filebrowserImageBrowseUrl = '/filemanager?type=Images',
	// config.filebrowserImageUploadUrl = '/filemanager/upload?type=Images&_token='+token,
	// config.filebrowserBrowseUrl = '/filemanager?type=Files',
	// config.filebrowserUploadUrl = '/filemanager/upload?type=Files&_token='+token
	config.height = '350px';
};

CKEDITOR.on('dialogDefinition', function(ev){
	var dialogName = ev.data.name
	dialogDefinition = ev.data.definition;
	if(dialogName === 'image')
	{
			dialogDefinition.removeContents('Link');
			// dialogDefinition.removeContents('Upload');
			dialogDefinition.removeContents('advanced');
	}
});

