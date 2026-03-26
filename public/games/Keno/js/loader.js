////////////////////////////////////////////////////////////
// CANVAS LOADER
////////////////////////////////////////////////////////////

 /*!
 * 
 * START CANVAS PRELOADER - This is the function that runs to preload canvas asserts
 * 
 */
function initPreload(){
	toggleLoader(true);
	
	checkMobileEvent();
	
	$(window).resize(function(){
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(checkMobileOrientation, 1000);
	});
	resizeGameFunc();
	
	loader = new createjs.LoadQueue(false);
	manifest=[
			{src:'assets/background.png', id:'background'},
			{src:'assets/background_p.png', id:'backgroundP'},
			{src:'assets/logo.png', id:'logo'},
			{src:'assets/logo_p.png', id:'logoP'},
			{src:'assets/button_start.png', id:'buttonStart'},

			{src:'assets/button_play.png', id:'buttonPlay'},
			{src:'assets/item_drum_bottom.png', id:'itemDrumBottom'},
			{src:'assets/item_drum_top.png', id:'itemDrumTop'},
			{src:'assets/item_divider.png', id:'itemDivider'},
			{src:'assets/item_divider_p.png', id:'itemDividerP'},
			{src:'assets/item_field.png', id:'itemField'},
			{src:'assets/button_arrow_left.png', id:'buttonArrowL'},
			{src:'assets/button_arrow_right.png', id:'buttonArrowR'},
			{src:'assets/button_auto.png', id:'buttonAuto'},
			{src:'assets/button_clear.png', id:'buttonClear'},
			{src:'assets/item_highlight.png', id:'itemHighlight'},
			{src:'assets/item_table.png', id:'itemTable'},
			{src:'assets/item_table_p.png', id:'itemTableP'},
			{src:'assets/item_table_bg_p.png', id:'itemTableBgP'},
			{src:'assets/item_number.png', id:'itemNumber'},
			{src:'assets/item_number_select.png', id:'itemNumberSelect'},
			{src:'assets/item_number_hit.png', id:'itemNumberHit'},
			{src:'assets/item_number_win.png', id:'itemNumberWin'},
			{src:'assets/item_tube.png', id:'itemTube'},
			{src:'assets/item_result_score.png', id:'itemResultScore'},
			{src:'assets/item_ball_white.png', id:'itemBallWhite'},
			{src:'assets/item_ball_h.png', id:'itemBallH'},
			{src:'assets/item_ball_dim.png', id:'itemBallDim'},
		
			{src:'assets/button_facebook.png', id:'buttonFacebook'},
			{src:'assets/button_twitter.png', id:'buttonTwitter'},
			{src:'assets/button_whatsapp.png', id:'buttonWhatsapp'},
			{src:'assets/button_continue.png', id:'buttonContinue'},
			{src:'assets/item_result.png', id:'itemResult'},
			{src:'assets/item_result_p.png', id:'itemResultP'},
			{src:'assets/button_confirm.png', id:'buttonConfirm'},
			{src:'assets/button_cancel.png', id:'buttonCancel'},
			{src:'assets/button_fullscreen.png', id:'buttonFullscreen'},
			{src:'assets/button_sound_on.png', id:'buttonSoundOn'},
			{src:'assets/button_sound_off.png', id:'buttonSoundOff'},
			{src:'assets/button_music_on.png', id:'buttonMusicOn'},
			{src:'assets/button_music_off.png', id:'buttonMusicOff'},
			{src:'assets/button_exit.png', id:'buttonExit'},
			{src:'assets/button_settings.png', id:'buttonSettings'}
	];

	for(var n=0; n<ballAssets.length; n++){
		manifest.push({src:ballAssets[n], id:'bgBall'+n});
	}

	//memberpayment
	if(typeof memberData != 'undefined' && memberSettings.enableMembership){
		addMemberRewardAssets();
	}
	
	if ( typeof addScoreboardAssets == 'function' ) { 
		addScoreboardAssets();
	}
	
	soundOn = true;
	if($.browser.mobile || isTablet){
		if(!enableMobileSound){
			soundOn=false;
		}
	}else{
		if(!enableDesktopSound){
			soundOn=false;
		}
	}
	
	if(soundOn){
		manifest.push({src:'assets/sounds/sound_click.ogg', id:'soundButton'});
		manifest.push({src:'assets/sounds/sound_error.ogg', id:'soundError'});
		manifest.push({src:'assets/sounds/sound_start.ogg', id:'soundStart'});
		manifest.push({src:'assets/sounds/sound_end.ogg', id:'soundEnd'});
		manifest.push({src:'assets/sounds/sound_win.ogg', id:'soundWin'});
		manifest.push({src:'assets/sounds/sound_nowin.ogg', id:'soundNoWin'});
		manifest.push({src:'assets/sounds/sound_result.ogg', id:'soundResult'});
		manifest.push({src:'assets/sounds/sound_hit.ogg', id:'soundHit'});
		manifest.push({src:'assets/sounds/sound_hitwin.ogg', id:'soundHitWin'});
		manifest.push({src:'assets/sounds/sound_drop.ogg', id:'soundDrop'});
		manifest.push({src:'assets/sounds/sound_pipe.ogg', id:'soundPipe'});
		manifest.push({src:'assets/sounds/sound_clear.ogg', id:'soundClear'});
		manifest.push({src:'assets/sounds/sound_auto.ogg', id:'soundAuto'});
		manifest.push({src:'assets/sounds/sound_play.ogg', id:'soundPlay'});
		manifest.push({src:'assets/sounds/sound_drum.ogg', id:'soundDrum'});
		
		createjs.Sound.alternateExtensions = ["mp3"];
		loader.installPlugin(createjs.Sound);
	}
	
	loader.addEventListener("complete", handleComplete);
	loader.addEventListener("fileload", fileComplete);
	loader.addEventListener("error",handleFileError);
	loader.on("progress", handleProgress, this);
	loader.loadManifest(manifest);
}

/*!
 * 
 * CANVAS FILE COMPLETE EVENT - This is the function that runs to update when file loaded complete
 * 
 */
function fileComplete(evt) {
	var item = evt.item;
	//console.log("Event Callback file loaded ", evt.item.id);
}

/*!
 * 
 * CANVAS FILE HANDLE EVENT - This is the function that runs to handle file error
 * 
 */
function handleFileError(evt) {
	console.log("error ", evt);
}

/*!
 * 
 * CANVAS PRELOADER UPDATE - This is the function that runs to update preloder progress
 * 
 */
function handleProgress() {
	$('#mainLoader span').html(Math.round(loader.progress/1*100)+' percent');
}

/*!
 * 
 * CANVAS PRELOADER COMPLETE - This is the function that runs when preloader is complete
 * 
 */
function handleComplete() {
	toggleLoader(false);
	initMain();
};

/*!
 * 
 * TOGGLE LOADER - This is the function that runs to display/hide loader
 * 
 */
function toggleLoader(con){
	if(con){
		$('#mainLoader').show();
	}else{
		$('#mainLoader').hide();
	}
}