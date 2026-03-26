////////////////////////////////////////////////////////////
// CANVAS
////////////////////////////////////////////////////////////
var stage
var canvasW=0;
var canvasH=0;

/*!
 * 
 * START GAME CANVAS - This is the function that runs to setup game canvas
 * 
 */
function initGameCanvas(w,h){
	var gameCanvas = document.getElementById("gameCanvas");
	gameCanvas.width = w;
	gameCanvas.height = h;
	
	canvasW=w;
	canvasH=h;
	stage = new createjs.Stage("gameCanvas");
	
	createjs.Touch.enable(stage);
	stage.enableMouseOver(20);
	stage.mouseMoveOutside = true;
	
	createjs.Ticker.framerate = 60;
	createjs.Ticker.addEventListener("tick", tick);
}

var guide = false;
var canvasContainer, mainContainer, gameContainer, instructionContainer, mapContainer, objectsContainer, resultContainer, scoreContainer, moveContainer, confirmContainer;
var guideline, bg, logo, buttonOk, result, shadowResult, buttonReplay, buttonFacebook, buttonTwitter, buttonWhatsapp, buttonFullscreen, buttonSoundOn, buttonSoundOff;

$.paytable = {};
$.buttons = {};
$.balls = {};
$.tubes = {};

/*!
 * 
 * BUILD GAME CANVAS ASSERTS - This is the function that runs to build game canvas asserts
 * 
 */
function buildGameCanvas(){
	canvasContainer = new createjs.Container();
	mainContainer = new createjs.Container();
	buttonBetContainer = new createjs.Container();
	buttonPlayContainer = new createjs.Container();
	gameContainer = new createjs.Container();
	gameTableContainer = new createjs.Container();
	gameTablePrizeContainer = new createjs.Container();
	gameTableContainerP = new createjs.Container();
	gameTablePrizeContainerP = new createjs.Container();
	gameNumberTopContainer = new createjs.Container();
	gameNumberBottomContainer = new createjs.Container();
	drumContainer = new createjs.Container();
	drumBallsContainer = new createjs.Container();
	pipeContainer = new createjs.Container();
	pipeContainerP = new createjs.Container();
	pipeBallsContainer = new createjs.Container();
	pipeBallsContainerP = new createjs.Container();
	statusContainer = new createjs.Container();
	resultContainer = new createjs.Container();
	confirmContainer = new createjs.Container();
	
	
	bg = new createjs.Bitmap(loader.getResult('background'));
	bgP = new createjs.Bitmap(loader.getResult('backgroundP'));
	logo = new createjs.Bitmap(loader.getResult('logo'));
	logoP = new createjs.Bitmap(loader.getResult('logoP'));
	
	buttonStart = new createjs.Bitmap(loader.getResult('buttonStart'));
	centerReg(buttonStart);
	
	//game
	itemBetField = new createjs.Bitmap(loader.getResult('itemField'));
	centerReg(itemBetField);
	betTxt = new createjs.Text();
	betTxt.font = "25px montheavy_demo";
	betTxt.color = '#fff';
	betTxt.textAlign = "center";
	betTxt.textBaseline='alphabetic';
	betTxt.y = 10;
	buttonBetL = new createjs.Bitmap(loader.getResult('buttonArrowL'));
	centerReg(buttonBetL);
	buttonBetR = new createjs.Bitmap(loader.getResult('buttonArrowR'));
	centerReg(buttonBetR);
	buttonBetL.x = -84;
	buttonBetR.x = 84;
	buttonBetContainer.addChild(itemBetField, betTxt, buttonBetL, buttonBetR);

	itemPlayField = new createjs.Bitmap(loader.getResult('itemField'));
	centerReg(itemPlayField);
	playTxt = new createjs.Text();
	playTxt.font = "25px montheavy_demo";
	playTxt.color = '#fff';
	playTxt.textAlign = "center";
	playTxt.textBaseline='alphabetic';
	playTxt.y = 10;
	buttonPlayL = new createjs.Bitmap(loader.getResult('buttonArrowL'));
	centerReg(buttonPlayL);
	buttonPlayR = new createjs.Bitmap(loader.getResult('buttonArrowR'));
	centerReg(buttonPlayR);
	buttonPlayL.x = -84;
	buttonPlayR.x = 84;
	buttonPlayContainer.addChild(itemPlayField, playTxt, buttonPlayL, buttonPlayR);

	buttonAuto = new createjs.Bitmap(loader.getResult('buttonAuto'));
	centerReg(buttonAuto);

	buttonClear = new createjs.Bitmap(loader.getResult('buttonClear'));
	centerReg(buttonClear);

	buttonPlay = new createjs.Bitmap(loader.getResult('buttonPlay'));
	centerReg(buttonPlay);

	itemStatus = new createjs.Bitmap(loader.getResult('itemStatus'));
	centerReg(itemStatus);

	tableHitsTxt = new createjs.Text();
	tableHitsTxt.font = "20px montheavy_demo";
	tableHitsTxt.color = '#13d0ee';
	tableHitsTxt.textAlign = "left";
	tableHitsTxt.textBaseline='alphabetic';
	tableHitsTxt.text = textDisplay.hits;

	tablePlaysTxt = new createjs.Text();
	tablePlaysTxt.font = "20px montheavy_demo";
	tablePlaysTxt.color = '#13d0ee';
	tablePlaysTxt.textAlign = "right";
	tablePlaysTxt.textBaseline='alphabetic';
	tablePlaysTxt.text = textDisplay.pays;

	tableHitsTxt.x = 27;
	tablePlaysTxt.x = 173;
	tableHitsTxt.y = tablePlaysTxt.y = 45;

	itemTable = new createjs.Bitmap(loader.getResult('itemTable'));

	itemDivider1 = new createjs.Bitmap(loader.getResult('itemDivider'));
	centerReg(itemDivider1);
	itemDivider1.x = 102;
	itemDivider1.y = 240;

	tableBetTxt = new createjs.Text();
	tableBetTxt.font = "20px montheavy_demo";
	tableBetTxt.color = '#13d0ee';
	tableBetTxt.textAlign = "center";
	tableBetTxt.textBaseline='alphabetic';
	tableBetTxt.text = textDisplay.marked;
	tableBetTxt.x = itemDivider1.x;
	tableBetTxt.y = itemDivider1.y + 25;

	tableBetAmountTxt = new createjs.Text();
	tableBetAmountTxt.font = "25px montheavy_demo";
	tableBetAmountTxt.color = '#fff';
	tableBetAmountTxt.textAlign = "center";
	tableBetAmountTxt.textBaseline='alphabetic';
	tableBetAmountTxt.x = itemDivider1.x;
	tableBetAmountTxt.y = itemDivider1.y + 52;

	itemDivider2 = new createjs.Bitmap(loader.getResult('itemDivider'));
	centerReg(itemDivider2);
	itemDivider2.x = itemDivider1.x;
	itemDivider2.y = itemDivider1.y + 68;

	tableWinTxt = new createjs.Text();
	tableWinTxt.font = "20px montheavy_demo";
	tableWinTxt.color = '#13d0ee';
	tableWinTxt.textAlign = "center";
	tableWinTxt.textBaseline='alphabetic';
	tableWinTxt.text = textDisplay.win;
	tableWinTxt.x = itemDivider2.x;
	tableWinTxt.y = itemDivider2.y + 25;

	tableWinAmountTxt = new createjs.Text();
	tableWinAmountTxt.font = "25px montheavy_demo";
	tableWinAmountTxt.color = '#fff';
	tableWinAmountTxt.textAlign = "center";
	tableWinAmountTxt.textBaseline='alphabetic';
	tableWinAmountTxt.x = itemDivider2.x;
	tableWinAmountTxt.y = itemDivider2.y + 52;

	itemDivider3 = new createjs.Bitmap(loader.getResult('itemDivider'));
	centerReg(itemDivider3);
	itemDivider3.x = itemDivider2.x;
	itemDivider3.y = itemDivider2.y + 68;

	tableCreditTxt = new createjs.Text();
	tableCreditTxt.font = "20px montheavy_demo";
	tableCreditTxt.color = '#13d0ee';
	tableCreditTxt.textAlign = "center";
	tableCreditTxt.textBaseline='alphabetic';
	tableCreditTxt.text = textDisplay.credits;
	tableCreditTxt.x = itemDivider3.x;
	tableCreditTxt.y = itemDivider3.y + 25;

	tableCreditAmountTxt = new createjs.Text();
	tableCreditAmountTxt.font = "25px montheavy_demo";
	tableCreditAmountTxt.color = '#fff';
	tableCreditAmountTxt.textAlign = "center";
	tableCreditAmountTxt.textBaseline='alphabetic';
	tableCreditAmountTxt.x = itemDivider3.x;
	tableCreditAmountTxt.y = itemDivider3.y + 52;

	gameTableContainer.addChild(itemTable, gameTablePrizeContainer, tableHitsTxt, tablePlaysTxt, itemDivider1, tableBetTxt, tableBetAmountTxt, itemDivider2, tableWinTxt, tableWinAmountTxt, itemDivider3, tableCreditTxt, tableCreditAmountTxt);

	tableHitsPTxt = new createjs.Text();
	tableHitsPTxt.font = "20px montheavy_demo";
	tableHitsPTxt.color = '#13d0ee';
	tableHitsPTxt.textAlign = "left";
	tableHitsPTxt.textBaseline='alphabetic';
	tableHitsPTxt.text = textDisplay.hits;

	tablePlaysPTxt = new createjs.Text();
	tablePlaysPTxt.font = "20px montheavy_demo";
	tablePlaysPTxt.color = '#13d0ee';
	tablePlaysPTxt.textAlign = "right";
	tablePlaysPTxt.textBaseline='alphabetic';
	tablePlaysPTxt.text = textDisplay.pays;

	tableHitsPTxt.x = 385;
	tablePlaysPTxt.x = tableHitsPTxt.x + 146;
	tableHitsPTxt.y = tablePlaysPTxt.y = 39;
	gameTablePrizeContainerP.x = tableHitsPTxt.x;

	itemTableExpand = new createjs.Bitmap(loader.getResult('itemTable'));
	itemTableExpand.regX = 28;
	itemTableExpand.regY = itemTableExpand.image.naturalHeight - 10;
	itemTableExpand.x = tableHitsPTxt.x;
	itemTableP = new createjs.Bitmap(loader.getResult('itemTableP'));
	itemTableBgP = new createjs.Bitmap(loader.getResult('itemTableBgP'));
	
	tableBetPTxt = new createjs.Text();
	tableBetPTxt.font = "20px montheavy_demo";
	tableBetPTxt.color = '#13d0ee';
	tableBetPTxt.textAlign = "center";
	tableBetPTxt.textBaseline='alphabetic';
	tableBetPTxt.text = textDisplay.marked;
	tableBetPTxt.x = 190;
	tableBetPTxt.y = 39;

	tableBetAmountPTxt = new createjs.Text();
	tableBetAmountPTxt.font = "20px montheavy_demo";
	tableBetAmountPTxt.color = '#fff';
	tableBetAmountPTxt.textAlign = "center";
	tableBetAmountPTxt.textBaseline='alphabetic';
	tableBetAmountPTxt.x = tableBetPTxt.x;
	tableBetAmountPTxt.y = tableBetPTxt.y + 25;

	itemDividerP1 = new createjs.Bitmap(loader.getResult('itemDividerP'));
	centerReg(itemDividerP1);
	itemDividerP1.x = tableBetPTxt.x + 53;
	itemDividerP1.y = 45;

	tableWinPTxt = new createjs.Text();
	tableWinPTxt.font = "20px montheavy_demo";
	tableWinPTxt.color = '#13d0ee';
	tableWinPTxt.textAlign = "center";
	tableWinPTxt.textBaseline='alphabetic';
	tableWinPTxt.text = textDisplay.win;
	tableWinPTxt.x = 300;
	tableWinPTxt.y = 39;

	tableWinAmountPTxt = new createjs.Text();
	tableWinAmountPTxt.font = "20px montheavy_demo";
	tableWinAmountPTxt.color = '#fff';
	tableWinAmountPTxt.textAlign = "center";
	tableWinAmountPTxt.textBaseline='alphabetic';
	tableWinAmountPTxt.x = tableWinPTxt.x;
	tableWinAmountPTxt.y = tableWinPTxt.y + 25;

	itemDividerP2 = new createjs.Bitmap(loader.getResult('itemDividerP'));
	centerReg(itemDividerP2);
	itemDividerP2.x = tableWinPTxt.x + 60;
	itemDividerP2.y = 45;

	tableCreditPTxt = new createjs.Text();
	tableCreditPTxt.font = "20px montheavy_demo";
	tableCreditPTxt.color = '#13d0ee';
	tableCreditPTxt.textAlign = "center";
	tableCreditPTxt.textBaseline='alphabetic';
	tableCreditPTxt.text = textDisplay.credits;
	tableCreditPTxt.x = 75;
	tableCreditPTxt.y = 39;

	tableCreditAmountPTxt = new createjs.Text();
	tableCreditAmountPTxt.font = "20px montheavy_demo";
	tableCreditAmountPTxt.color = '#fff';
	tableCreditAmountPTxt.textAlign = "center";
	tableCreditAmountPTxt.textBaseline='alphabetic';
	tableCreditAmountPTxt.x = tableCreditPTxt.x;
	tableCreditAmountPTxt.y = tableCreditPTxt.y + 25;

	itemDividerP3 = new createjs.Bitmap(loader.getResult('itemDividerP'));
	centerReg(itemDividerP3);
	itemDividerP3.x = tableCreditPTxt.x + 60;
	itemDividerP3.y = 45;

	buttonExpand = new createjs.Bitmap(loader.getResult('buttonArrowL'));
	centerReg(buttonExpand);
	buttonExpand.rotation = -90;
	buttonExpand.scaleX = buttonExpand.scaleY = .9;
	buttonExpand.x = 455;

	tableMask = new createjs.Shape();	
	tableMask.graphics.beginFill('red').drawRect(0, 0, 170, 38);
	tableMask.x = tableHitsPTxt.x-10;
	tableMask.y = tableHitsPTxt.y;

	tableExpandMask = new createjs.Shape();	
	tableExpandMask.graphics.beginFill('red').drawRect(0, 0, 200, 300);
	tableExpandMask.x = tableHitsPTxt.x-20;
	tableExpandMask.y = tableHitsPTxt.y;
	itemTableExpand.mask = tableExpandMask;

	gameTableContainerP.addChild(itemTableP, itemTableExpand, itemTableBgP, gameTablePrizeContainerP, tableHitsPTxt, tablePlaysPTxt, tableBetPTxt, tableCreditPTxt, tableCreditAmountPTxt, itemDividerP3, tableBetAmountPTxt, itemDividerP1, tableWinPTxt, tableWinAmountPTxt, itemDividerP2, buttonExpand);

	var numberTop = 1;
	var numberBottom = 41;
	var pos = {x:0, y:0, col:9, colCal:0, spaceX:57, spaceY:54}
	for(var n=0; n<40; n++){
		$.buttons['number'+(numberTop+n)] = new createjs.Container();
		$.buttons['number'+(numberBottom+n)] = new createjs.Container();

		$.buttons['number'+(numberTop+n)].x = $.buttons['number'+(numberBottom+n)].x = pos.x;
		$.buttons['number'+(numberTop+n)].y = $.buttons['number'+(numberBottom+n)].y = pos.y;
		
		var bgTop = new createjs.Bitmap(loader.getResult('itemNumber'));
		centerReg(bgTop);

		var bgSelectTop = new createjs.Bitmap(loader.getResult('itemNumberSelect'));
		centerReg(bgSelectTop);

		var bgHitTop = new createjs.Bitmap(loader.getResult('itemNumberHit'));
		centerReg(bgHitTop);

		var bgWinTop = new createjs.Bitmap(loader.getResult('itemNumberWin'));
		centerReg(bgWinTop);

		var numberTopTxt = new createjs.Text();
		numberTopTxt.font = "25px bebasregular";
		numberTopTxt.color = '#fff';
		numberTopTxt.textAlign = "center";
		numberTopTxt.textBaseline='alphabetic';
		numberTopTxt.text = (numberTop+n);
		numberTopTxt.y = 8;

		var maskW = 40;
		var maskH = 35;
		var ballMaskTop = new createjs.Shape();
		ballMaskTop.graphics.beginFill('red').drawRoundRectComplex(-(maskW/2), -(maskH/2), maskW, maskH, 8, 8, 8, 8);

		var ballContainerTop = new createjs.Container();
		ballContainerTop.mask = ballMaskTop;
		$.buttons['number'+(numberTop+n)].ballContainer = ballContainerTop;
		$.buttons['number'+(numberTop+n)].addChild(bgTop, bgSelectTop, bgHitTop, bgWinTop, numberTopTxt, ballContainerTop);

		var bgBottom = new createjs.Bitmap(loader.getResult('itemNumber'));
		centerReg(bgBottom);

		var bgSelectBottom = new createjs.Bitmap(loader.getResult('itemNumberSelect'));
		centerReg(bgSelectBottom);

		var bgHitBottom = new createjs.Bitmap(loader.getResult('itemNumberHit'));
		centerReg(bgHitBottom);

		var bgWinBottom = new createjs.Bitmap(loader.getResult('itemNumberWin'));
		centerReg(bgWinBottom);

		var numberBottomTxt = new createjs.Text();
		numberBottomTxt.font = "25px bebasregular";
		numberBottomTxt.color = '#fff';
		numberBottomTxt.textAlign = "center";
		numberBottomTxt.textBaseline='alphabetic';
		numberBottomTxt.text = (numberBottom+n);
		numberBottomTxt.y = 8;

		var maskW = 40;
		var maskH = 35;
		var ballMaskBottom = new createjs.Shape();
		ballMaskBottom.graphics.beginFill('red').drawRoundRectComplex(-(maskW/2), -(maskH/2), maskW, maskH, 8, 8, 8, 8);

		var ballContainerBottom = new createjs.Container();
		ballContainerBottom.mask = ballMaskBottom;
		$.buttons['number'+(numberBottom+n)].ballContainer = ballContainerBottom;
		$.buttons['number'+(numberBottom+n)].addChild(bgBottom, bgSelectBottom, bgHitBottom, bgWinBottom, numberBottomTxt, ballContainerBottom);

		$.buttons['number'+(numberTop+n)].numberSelect = bgSelectTop;
		$.buttons['number'+(numberTop+n)].numberHit = bgHitTop;
		$.buttons['number'+(numberTop+n)].numberWin = bgWinTop;
		$.buttons['number'+(numberTop+n)].number = (numberTop+n);
		$.buttons['number'+(numberBottom+n)].numberSelect = bgSelectBottom;
		$.buttons['number'+(numberBottom+n)].numberHit = bgHitBottom;
		$.buttons['number'+(numberBottom+n)].numberWin = bgWinBottom;
		$.buttons['number'+(numberBottom+n)].number = (numberBottom+n);

		pos.x += pos.spaceX;
		pos.colCal++;
		if(pos.colCal > pos.col){
			pos.colCal = 0;
			pos.x = 0;
			pos.y += pos.spaceY;
		}

		gameNumberTopContainer.addChild($.buttons['number'+(numberTop+n)]);
		gameNumberBottomContainer.addChild($.buttons['number'+(numberBottom+n)]);
	}

	itemDrumBottom = new createjs.Bitmap(loader.getResult('itemDrumBottom'));
	centerReg(itemDrumBottom);
	itemDrumTop = new createjs.Bitmap(loader.getResult('itemDrumTop'));
	centerReg(itemDrumTop);
	drumMask = new createjs.Shape();
	drumMask.graphics.beginFill('red').drawCircle(0, 0, 100);
	drumBallsContainer.mask = drumMask;
	drumContainer.addChild(itemDrumBottom, drumBallsContainer, itemDrumTop);
	
	pipeContainer.addChild(pipeBallsContainer);
	pipeContainerP.addChild(pipeBallsContainerP);
	pipeContainerP.rotation = -90;

	for(var n=0; n<3; n++){
		$.tubes[n]  = new createjs.Bitmap(loader.getResult('itemTube'));
		centerReg($.tubes[n]);
		$.tubes[n].regY = 0;
		pipeContainer.addChild($.tubes[n]);

		$.tubes['p'+n]  = new createjs.Bitmap(loader.getResult('itemTube'));
		centerReg($.tubes['p'+n]);
		$.tubes['p'+n].regY = 0;
		pipeContainerP.addChild($.tubes['p'+n]);
	}

	statusTxt = new createjs.Text();
	statusTxt.font = "25px montheavy_demo";
	statusTxt.color = '#fff';
	statusTxt.textAlign = "center";
	statusTxt.textBaseline='alphabetic';
	statusContainer.addChild(statusTxt);
	
	//result
	itemResult = new createjs.Bitmap(loader.getResult('itemResult'));
	itemResultP = new createjs.Bitmap(loader.getResult('itemResultP'));
	
	buttonContinue = new createjs.Bitmap(loader.getResult('buttonContinue'));
	centerReg(buttonContinue);
	
	resultShareTxt = new createjs.Text();
	resultShareTxt.font = "25px montheavy_demo";
	resultShareTxt.color = '#0d5a7b';
	resultShareTxt.textAlign = "center";
	resultShareTxt.textBaseline='alphabetic';
	resultShareTxt.text = textDisplay.share;
	
	resultTitleTxt = new createjs.Text();
	resultTitleTxt.font = "50px montheavy_demo";
	resultTitleTxt.color = '#0d5a7b';
	resultTitleTxt.textAlign = "center";
	resultTitleTxt.textBaseline='alphabetic';
	resultTitleTxt.text = textDisplay.resultTitle;
	
	resultDescTxt = new createjs.Text();
	resultDescTxt.font = "55px montheavy_demo";
	resultDescTxt.lineHeight = 45;
	resultDescTxt.color = '#ff9d00';
	resultDescTxt.textAlign = "center";
	resultDescTxt.textBaseline='alphabetic';
	resultDescTxt.text = '';

	itemResultScore = new createjs.Bitmap(loader.getResult('itemResultScore'));
	centerReg(itemResultScore);
	
	
	buttonFacebook = new createjs.Bitmap(loader.getResult('buttonFacebook'));
	buttonTwitter = new createjs.Bitmap(loader.getResult('buttonTwitter'));
	buttonWhatsapp = new createjs.Bitmap(loader.getResult('buttonWhatsapp'));
	centerReg(buttonFacebook);
	createHitarea(buttonFacebook);
	centerReg(buttonTwitter);
	createHitarea(buttonTwitter);
	centerReg(buttonWhatsapp);
	createHitarea(buttonWhatsapp);
	
	buttonFullscreen = new createjs.Bitmap(loader.getResult('buttonFullscreen'));
	centerReg(buttonFullscreen);
	buttonSoundOn = new createjs.Bitmap(loader.getResult('buttonSoundOn'));
	centerReg(buttonSoundOn);
	buttonSoundOff = new createjs.Bitmap(loader.getResult('buttonSoundOff'));
	centerReg(buttonSoundOff);
	buttonSoundOn.visible = false;
	buttonMusicOn = new createjs.Bitmap(loader.getResult('buttonMusicOn'));
	centerReg(buttonMusicOn);
	buttonMusicOff = new createjs.Bitmap(loader.getResult('buttonMusicOff'));
	centerReg(buttonMusicOff);
	buttonMusicOn.visible = false;
	
	buttonExit = new createjs.Bitmap(loader.getResult('buttonExit'));
	centerReg(buttonExit);
	buttonSettings = new createjs.Bitmap(loader.getResult('buttonSettings'));
	centerReg(buttonSettings);
	
	createHitarea(buttonFullscreen);
	createHitarea(buttonSoundOn);
	createHitarea(buttonSoundOff);
	createHitarea(buttonMusicOn);
	createHitarea(buttonMusicOff);
	createHitarea(buttonExit);
	createHitarea(buttonSettings);
	optionsContainer = new createjs.Container();
	optionsContainer.addChild(buttonFullscreen, buttonSoundOn, buttonSoundOff, buttonMusicOn, buttonMusicOff, buttonExit);
	optionsContainer.visible = false;
	
	//exit
	itemExit = new createjs.Bitmap(loader.getResult('itemResult'));
	itemExitP = new createjs.Bitmap(loader.getResult('itemResultP'));
	
	buttonConfirm = new createjs.Bitmap(loader.getResult('buttonConfirm'));
	centerReg(buttonConfirm);
	
	buttonCancel = new createjs.Bitmap(loader.getResult('buttonCancel'));
	centerReg(buttonCancel);
	
	popTitleTxt = new createjs.Text();
	popTitleTxt.font = "50px montheavy_demo";
	popTitleTxt.color = "#0d5a7b";
	popTitleTxt.textAlign = "center";
	popTitleTxt.textBaseline='alphabetic';
	popTitleTxt.text = textDisplay.exitTitle;
	
	popDescTxt = new createjs.Text();
	popDescTxt.font = "28px montheavy_demo";
	popDescTxt.color = "#0d5a7b";
	popDescTxt.textAlign = "center";
	popDescTxt.textBaseline='alphabetic';
	popDescTxt.text = textDisplay.exitMessage;
	
	confirmContainer.addChild(itemExit, itemExitP, popTitleTxt, popDescTxt, buttonConfirm, buttonCancel);
	confirmContainer.visible = false;
	
	if(guide){
		guideline = new createjs.Shape();	
		guideline.graphics.setStrokeStyle(2).beginStroke('red').drawRect((stageW-contentW)/2, (stageH-contentH)/2, contentW, contentH);
	}
	
	mainContainer.addChild(logo, logoP, buttonStart);
	gameContainer.addChild(gameTableContainer, pipeContainer, pipeContainerP, drumContainer, statusContainer, gameNumberTopContainer, gameNumberBottomContainer, gameTableContainerP, buttonBetContainer, buttonPlayContainer, buttonAuto, buttonClear, buttonPlay);
	resultContainer.addChild(itemResult, itemResultP, itemResultScore, buttonContinue, resultTitleTxt, resultDescTxt);
	
	if(shareEnable){
		resultContainer.addChild(resultShareTxt, buttonFacebook, buttonTwitter, buttonWhatsapp);
	}
	
	canvasContainer.addChild(bg, bgP, mainContainer, gameContainer, resultContainer, confirmContainer, optionsContainer, buttonSettings, guideline);
	stage.addChild(canvasContainer);
	
	changeViewport(viewport.isLandscape);
	resizeGameFunc();
}

function changeViewport(isLandscape){
	if(isLandscape){
		//landscape
		stageW=landscapeSize.w;
		stageH=landscapeSize.h;
		contentW = landscapeSize.cW;
		contentH = landscapeSize.cH;
	}else{
		//portrait
		stageW=portraitSize.w;
		stageH=portraitSize.h;
		contentW = portraitSize.cW;
		contentH = portraitSize.cH;
	}
	
	gameCanvas.width = stageW;
	gameCanvas.height = stageH;
	
	canvasW=stageW;
	canvasH=stageH;
	
	changeCanvasViewport();
}

function changeCanvasViewport(){
	if(canvasContainer!=undefined){
		if(viewport.isLandscape){
			bg.visible = true;
			bgP.visible = false;
			
			logo.visible = true;
			logoP.visible = false;
			
			buttonStart.x = canvasW/2;
			buttonStart.y = canvasH/100 * 76;
			
			//game
			
			//result
			itemResult.visible = true;
			itemResultP.visible = false;
			
			buttonFacebook.x = canvasW/100*43;
			buttonFacebook.y = canvasH/100*57;
			buttonTwitter.x = canvasW/2;
			buttonTwitter.y = canvasH/100*57;
			buttonWhatsapp.x = canvasW/100*57;
			buttonWhatsapp.y = canvasH/100*57;
			
			buttonContinue.x = canvasW/2;
			buttonContinue.y = canvasH/100 * 68;
	
			resultShareTxt.x = canvasW/2;
			resultShareTxt.y = canvasH/100 * 51;
	
			resultTitleTxt.x = canvasW/2;
			resultTitleTxt.y = canvasH/100 * 32;
	
			resultDescTxt.x = canvasW/2;
			resultDescTxt.y = canvasH/100 * 43;

			itemResultScore.x = canvasW/2;
			itemResultScore.y = canvasH/100 * 40;
			
			//exit
			itemExit.visible = true;
			itemExitP.visible = false;

			buttonConfirm.x = (canvasW/2);
			buttonConfirm.y = (canvasH/100 * 56);
			
			buttonCancel.x = (canvasW/2);
			buttonCancel.y = (canvasH/100 * 68);

			popTitleTxt.x = canvasW/2;
			popTitleTxt.y = canvasH/100 * 32;
			
			popDescTxt.x = canvasW/2;
			popDescTxt.y = canvasH/100 * 42;
		}else{
			bg.visible = false;
			bgP.visible = true;
			
			logo.visible = false;
			logoP.visible = true;
			
			buttonStart.x = canvasW/2;
			buttonStart.y = canvasH/100 * 80;
			
			//game
			
			//result
			itemResult.visible = false;
			itemResultP.visible = true;
			
			buttonFacebook.x = canvasW/100*39;
			buttonFacebook.y = canvasH/100*55;
			buttonTwitter.x = canvasW/2;
			buttonTwitter.y = canvasH/100*55;
			buttonWhatsapp.x = canvasW/100*61;
			buttonWhatsapp.y = canvasH/100*55;
			
			buttonContinue.x = canvasW/2;
			buttonContinue.y = canvasH/100 * 63;
	
			resultShareTxt.x = canvasW/2;
			resultShareTxt.y = canvasH/100 * 51;
	
			resultTitleTxt.x = canvasW/2;
			resultTitleTxt.y = canvasH/100 * 37;
	
			resultDescTxt.x = canvasW/2;
			resultDescTxt.y = canvasH/100 * 45;

			itemResultScore.x = canvasW/2;
			itemResultScore.y = canvasH/100 * 43;
			
			//exit
			itemExit.visible = false;
			itemExitP.visible = true;

			buttonConfirm.x = (canvasW/2);
			buttonConfirm.y = (canvasH/100 * 54);
			
			buttonCancel.x = (canvasW/2);
			buttonCancel.y = (canvasH/100 * 63);

			popTitleTxt.x = canvasW/2;
			popTitleTxt.y = canvasH/100 * 37;
			
			popDescTxt.x = canvasW/2;
			popDescTxt.y = canvasH/100 * 43;
		}
	}
}



/*!
 * 
 * RESIZE GAME CANVAS - This is the function that runs to resize game canvas
 * 
 */
function resizeCanvas(){
 	if(canvasContainer!=undefined){
		
		buttonSettings.x = (canvasW - offset.x) - 50;
		buttonSettings.y = offset.y + 45;
		
		var distanceNum = 60;
		var nextCount = 0;
		if(curPage != 'game'){
			buttonExit.visible = false;
			buttonSoundOn.x = buttonSoundOff.x = buttonSettings.x;
			buttonSoundOn.y = buttonSoundOff.y = buttonSettings.y+distanceNum;
			buttonSoundOn.x = buttonSoundOff.x;
			buttonSoundOn.y = buttonSoundOff.y = buttonSettings.y+distanceNum;

			if (typeof buttonMusicOn != "undefined") {
				buttonMusicOn.x = buttonMusicOff.x = buttonSettings.x;
				buttonMusicOn.y = buttonMusicOff.y = buttonSettings.y+(distanceNum*2);
				buttonMusicOn.x = buttonMusicOff.x;
				buttonMusicOn.y = buttonMusicOff.y = buttonSettings.y+(distanceNum*2);
				nextCount = 2;
			}else{
				nextCount = 1;
			}
			
			buttonFullscreen.x = buttonSettings.x;
			buttonFullscreen.y = buttonSettings.y+(distanceNum*(nextCount+1));
		}else{
			buttonExit.visible = true;
			buttonSoundOn.x = buttonSoundOff.x = buttonSettings.x;
			buttonSoundOn.y = buttonSoundOff.y = buttonSettings.y+distanceNum;
			buttonSoundOn.x = buttonSoundOff.x;
			buttonSoundOn.y = buttonSoundOff.y = buttonSettings.y+distanceNum;

			if (typeof buttonMusicOn != "undefined") {
				buttonMusicOn.x = buttonMusicOff.x = buttonSettings.x;
				buttonMusicOn.y = buttonMusicOff.y = buttonSettings.y+(distanceNum*2);
				buttonMusicOn.x = buttonMusicOff.x;
				buttonMusicOn.y = buttonMusicOff.y = buttonSettings.y+(distanceNum*2);
				nextCount = 2;
			}else{
				nextCount = 1;
			}
			
			buttonFullscreen.x = buttonSettings.x;
			buttonFullscreen.y = buttonSettings.y+(distanceNum*(nextCount+1));
			
			buttonExit.x = buttonSettings.x;
			buttonExit.y = buttonSettings.y+(distanceNum*(nextCount+2));
			
			resizeGameLayout();
		}
	}
}

/*!
 * 
 * REMOVE GAME CANVAS - This is the function that runs to remove game canvas
 * 
 */
 function removeGameCanvas(){
	 stage.autoClear = true;
	 stage.removeAllChildren();
	 stage.update();
	 createjs.Ticker.removeEventListener("tick", tick);
	 createjs.Ticker.removeEventListener("tick", stage);
 }

/*!
 * 
 * CANVAS LOOP - This is the function that runs for canvas loop
 * 
 */ 
function tick(event) {
	updateGame();
	stage.update(event);
}

/*!
 * 
 * CANVAS MISC FUNCTIONS
 * 
 */
function centerReg(obj){
	if(obj.image == undefined){
		return;
	}

	obj.regX=obj.image.naturalWidth/2;
	obj.regY=obj.image.naturalHeight/2;
}

function createHitarea(obj){
	obj.hitArea = new createjs.Shape(new createjs.Graphics().beginFill("#000").drawRect(0, 0, obj.image.naturalWidth, obj.image.naturalHeight));	
}