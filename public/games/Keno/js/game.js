////////////////////////////////////////////////////////////
// GAME v1.1
////////////////////////////////////////////////////////////

/*!
 * 
 * GAME SETTING CUSTOMIZATION START
 * 
 */

//ball assets
var ballAssets = [
	'assets/item_ball_1.png',
	'assets/item_ball_2.png',
	'assets/item_ball_3.png',
	'assets/item_ball_4.png',
	'assets/item_ball_5.png',
	'assets/item_ball_6.png',
	'assets/item_ball_7.png',
	'assets/item_ball_8.png',
];

//prize settings
var prizeSettings = [
	{
		play:2,
		paytable:[
			{hits:2, prize:15, percent:30}
		]
	},
	{
		play:3,
		paytable:[
			{hits:2, prize:2, percent:20},
			{hits:3, prize:48, percent:20}
		]
	},
	{
		play:4,
		paytable:[
			{hits:2, prize:2, percent:20},
			{hits:3, prize:5, percent:20},
			{hits:4, prize:100, percent:20}
		]
	},
	{
		play:5,
		paytable:[
			{hits:3, prize:3, percent:20},
			{hits:4, prize:13, percent:20},
			{hits:5, prize:383, percent:20}
		]
	},
	{
		play:6,
		paytable:[
			{hits:3, prize:3, percent:10},
			{hits:4, prize:4, percent:10},
			{hits:5, prize:75, percent:10},
			{hits:6, prize:1660, percent:10}
		]
	},
	{
		play:7,
		paytable:[
			{hits:3, prize:1, percent:10},
			{hits:4, prize:2, percent:10},
			{hits:5, prize:22, percent:10},
			{hits:6, prize:422, percent:10},
			{hits:7, prize:7000, percent:5}
		]
	},
	{
		play:8,
		paytable:[
			{hits:4, prize:2, percent:10},
			{hits:5, prize:13, percent:10},
			{hits:6, prize:100, percent:10},
			{hits:7, prize:1670, percent:10},
			{hits:8, prize:10000, percent:5}
		]
	},
	{
		play:9,
		paytable:[
			{hits:4, prize:1, percent:10},
			{hits:5, prize:6, percent:10},
			{hits:6, prize:44, percent:10},
			{hits:7, prize:362, percent:10},
			{hits:8, prize:4700, percent:10},
			{hits:9, prize:10000, percent:5}
		]
	},
	{
		play:10,
		paytable:[
			{hits:5, prize:5, percent:10},
			{hits:6, prize:24, percent:10},
			{hits:7, prize:146, percent:10},
			{hits:8, prize:1000, percent:10},
			{hits:9, prize:4500, percent:10},
			{hits:10, prize:10000, percent:5}
		]
	}
];

// Game settings
var gameSettings = {
    ballRadius: 40, 
    credit: 0, 
    betOptions: [1, 5, 10, 15, 20], 
    selectedBet: 1, 
    enablePercentage: true
};

// Function to update selected bet amount
function setSelectedBet(amount) {
    if (gameSettings.betOptions.includes(amount)) {
        gameSettings.selectedBet = amount;
        console.log("Bet amount updated:", amount);
    } else {
        console.warn("Invalid bet amount selected!");
    }
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function getSelectedBetAmount() {
    return gameSettings.betOptions.length > 0 ? gameSettings.betOptions[0] : 1; 
}

async function getPlayerId() {
    try {
        let response = await fetch('/player/id', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        let data = await response.json();
        return data.player_id || null;
    } catch (error) {
        console.error("Error fetching player ID:", error);
        return null;
    }
}

async function showPlayerCredit() {
    let playerId = await getPlayerId();
    console.log("Player ID:", playerId);

    if (playerId) {
        fetchPlayerCredit(playerId);
    } else {
        console.log("No player logged in");
    }
}

function fetchPlayerCredit(playerId) {
    fetch(`/player-balance/${playerId}`)
        .then(response => response.json())
        .then(data => {
            console.log("Player Credit:", data.player_coins);
            gameSettings.credit = data.player_coins; 
            console.log("Updated gameSettings.credit:", gameSettings.credit);
        })
        .catch(error => console.error("Error fetching player credit:", error));
}
showPlayerCredit();

function updatePlayerBalance(playerId, newBalance) {
    console.log("Sending balance update:", newBalance); 
    
    return fetch(`http://127.0.0.1:8000/api/update-player-balance/${playerId}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": getCsrfToken() 
        },
        body: JSON.stringify({ player_coins: newBalance })
    })
    .then(response => response.json())
    .then(data => {
        console.log("🔹 API Response:", data);
        if (!data.success) {
            throw new Error("API update failed!");
        }
        gameSettings.credit = data.player_coins; 
    })
    .catch(error => console.error("Failed to update balance:", error));
}

var textDisplay = {
	currency:'$',
	buttonBet:'BET $[NUMBER]',
	buttonPlay:'MARK [NUMBER]',
	hits:'HITS',
	pays:'PAYS',
	marked:'MARKED',
	win:'WIN',
	credits:'CREDITS',
	selectNumbers:'MARK [NUMBER] NUMBERS TO PLAY',
	notEnoughCredit:'NOT ENOUGH CREDIT TO PLAY',
	playing:'PLAYING...',
	revealNoWin:'BETTER LUCK NEXT TIME!',
	revealWin:'CONGRATULATION, YOU WON $[NUMBER]!',
	noCredit:'YOU HAVE NO MORE CREDIT!',
	exitTitle:'EXIT GAME',
	exitMessage:'ARE YOU SURE YOU\nWANT TO QUIT GAME?',
	share:'SHARE YOUR SCORE:',
	resultTitle:'GAME OVER',
	resultDesc:'$[NUMBER]',
};

//Social share, [SCORE] will replace with game score
var shareEnable = true; //toggle share
var shareTitle = 'Highscore on Power Keno is $[SCORE]';//social share score title
var shareMessage = '$[SCORE] is mine new highscore on Power Keno game! Try it now!'; //social share score message

/*!
 *
 * GAME SETTING CUSTOMIZATION END
 *
 */
var playerData = {win:0};
var gameData = {paused:true, betIndex:0, revealNumbers:[]};
var tweenData = {win:0, credit:0, bet:0};
var blinkData = {alpha:1};
var rotateData = {
	speed:.1,
	normalSpeed:.1,
	revealSpeed:.3,
	angle:0,
	depth:10,
	scale:.95,
	radiusX:0,
	radiusY:60
};

/*!
 * 
 * GAME BUTTONS - This is the function that runs to setup button event
 * 
 */
function buildGameButton(){
	$(window).focus(function() {
		if(!buttonSoundOn.visible){
			toggleSoundInMute(false);
		}

		if (typeof buttonMusicOn != "undefined") {
			if(!buttonMusicOn.visible){
				toggleMusicInMute(false);
			}
		}
	});
	
	$(window).blur(function() {
		if(!buttonSoundOn.visible){
			toggleSoundInMute(true);
		}

		if (typeof buttonMusicOn != "undefined") {
			if(!buttonMusicOn.visible){
				toggleMusicInMute(true);
			}
		}
	});
	
	if($.browser.mobile || isTablet){
		if(gameSettings.easeFollowMove){
			setupStageEvents();
		}
	}else{
		
	}

	buttonStart.cursor = "pointer";
	buttonStart.addEventListener("click", function(evt) {
		playSound('soundButton');
		goPage('game');
	});
	
	itemExit.addEventListener("click", function(evt) {
	});
	
	buttonContinue.cursor = "pointer";
	buttonContinue.addEventListener("click", function(evt) {
		playSound('soundButton');
		goPage('main');
	});
	
	buttonFacebook.cursor = "pointer";
	buttonFacebook.addEventListener("click", function(evt) {
		share('facebook');
	});
	
	buttonTwitter.cursor = "pointer";
	buttonTwitter.addEventListener("click", function(evt) {
		share('twitter');
	});
	buttonWhatsapp.cursor = "pointer";
	buttonWhatsapp.addEventListener("click", function(evt) {
		share('whatsapp');
	});
	
	buttonSoundOff.cursor = "pointer";
	buttonSoundOff.addEventListener("click", function(evt) {
		toggleSoundMute(true);
	});
	
	buttonSoundOn.cursor = "pointer";
	buttonSoundOn.addEventListener("click", function(evt) {
		toggleSoundMute(false);
	});

	if (typeof buttonMusicOff != "undefined") {
		buttonMusicOff.cursor = "pointer";
		buttonMusicOff.addEventListener("click", function(evt) {
			toggleMusicMute(true);
		});
	}
	
	if (typeof buttonMusicOn != "undefined") {
		buttonMusicOn.cursor = "pointer";
		buttonMusicOn.addEventListener("click", function(evt) {
			toggleMusicMute(false);
		});
	}
	
	buttonFullscreen.cursor = "pointer";
	buttonFullscreen.addEventListener("click", function(evt) {
		toggleFullScreen();
	});
	
	buttonExit.cursor = "pointer";
	buttonExit.addEventListener("click", function(evt) {
		togglePop(true);
		toggleOption();
	});
	
	buttonSettings.cursor = "pointer";
	buttonSettings.addEventListener("click", function(evt) {
		toggleOption();
	});
	
	buttonConfirm.cursor = "pointer";
	buttonConfirm.addEventListener("click", function(evt) {
		playSound('soundButton');
		togglePop(false);
		
		stopGame();
		goPage('main');
	});
	
	buttonCancel.cursor = "pointer";
	buttonCancel.addEventListener("click", function(evt) {
		playSound('soundButton');
		togglePop(false);
	});

	buttonBetL.cursor = "pointer";
	buttonBetL.addEventListener("click", function(evt) {
		toggleGameBet(false);
	});

	buttonBetR.cursor = "pointer";
	buttonBetR.addEventListener("click", function(evt) {
		toggleGameBet(true);
	});

	buttonPlayL.cursor = "pointer";
	buttonPlayL.addEventListener("click", function(evt) {
		toggleGamePlay(false);
	});

	buttonPlayR.cursor = "pointer";
	buttonPlayR.addEventListener("click", function(evt) {
		toggleGamePlay(true);
	});

	buttonAuto.cursor = "pointer";
	buttonAuto.addEventListener("click", function(evt) {
		autoSelectNumbers();
	});

	buttonClear.cursor = "pointer";
	buttonClear.addEventListener("click", function(evt) {
		if(gameData.playing || gameData.complete){
			playSound('soundError');
			return;
		}

		playSound('soundClear');
		resetNumbers(true);
	});

	buttonPlay.cursor = "pointer";
	buttonPlay.addEventListener("click", function(evt) {
		if(gameData.numbers == 0 || gameData.numbers.length != playerData.play){
			playSound('soundError')
			return
		}
		tryPlayNumbers();
	});

	buttonExpand.cursor = "pointer";
	buttonExpand.addEventListener("click", function(evt) {
		playSound('soundButton');
		togglePayoutTable();
	});

	gameData.resultNumbers = [];
	gameData.resultAssets = [];

	var countAssets = 0;
	var maxAssets = ballAssets.length;
	for(var n=0; n<80; n++){
		gameData.resultAssets.push(countAssets);
		countAssets++;
		countAssets = countAssets > maxAssets-1 ? 0 : countAssets;

		gameData.resultNumbers.push(n+1);
		$.buttons['number'+(n+1)].cursor = "pointer";
		$.buttons['number'+(n+1)].addEventListener("click", function(evt) {
			selectPlayNumber(evt.currentTarget);
		});
	}

	sortOnObject(prizeSettings, 'play', false);
	for(var n=0; n<prizeSettings.length; n++){
		sortOnObject(prizeSettings[n].paytable, 'hits', true);
	}

	buildDrumBalls();
}

/*!
 * 
 * TOGGLE POP - This is the function that runs to toggle popup overlay
 * 
 */
function togglePop(con){
	confirmContainer.visible = con;
}


/*!
 * 
 * DISPLAY PAGES - This is the function that runs to display pages
 * 
 */
var curPage=''
function goPage(page){
	curPage=page;
	
	mainContainer.visible = false;
	gameContainer.visible = false;
	resultContainer.visible = false;
	
	var targetContainer = null;
	switch(page){
		case 'main':
			targetContainer = mainContainer;
		break;
		
		case 'game':
			targetContainer = gameContainer;
			startGame();
		break;
		
		case 'result':
			targetContainer = resultContainer;
			stopGame();
			togglePop(false);
			playSound('soundResult');

			tweenData.win = 0;
			TweenMax.to(tweenData, .5, {win:playerData.totalWin, overwrite:true, onUpdate:function(){
				resultDescTxt.text = textDisplay.resultDesc.replace('[NUMBER]', addCommas(Math.floor(tweenData.win)));
			}});
			
			saveGame(playerData.totalWin);
		break;
	}
	
	if(targetContainer != null){
		targetContainer.visible = true;
		targetContainer.alpha = 0;
		TweenMax.to(targetContainer, .5, {alpha:1, overwrite:true});
	}
	
	resizeCanvas();
}

/*!
 * 
 * START GAME - This is the function that runs to start game
 * 
 */
function startGame(){
	gameData.paused = false;
	gameData.betIndex = 0;
	gameData.playIndex = 0;
	gameData.playing = false;
	gameData.result = false;
	gameData.complete = false;
	
	tweenData.win = 0;
	tweenData.credit = 0;
	tweenData.bet = 0;

	playerData.win = 0;
	playerData.totalWin = 0;
	playerData.credit = gameSettings.credit;
	playerData.bet = gameSettings.betOptions[gameData.betIndex];
	playerData.play = prizeSettings[gameData.playIndex].play;

	gameData.minPlay = prizeSettings[0].play;
	gameData.maxPlay = prizeSettings[prizeSettings.length-1].play;
	gameData.playNumbers = [];

	pipeBallsContainer.removeAllChildren();
	resetNumbers(true);
	updateGameStats();
	updatePaytable();
	showGameStatus('select');
	animateBlink(blinkData, .5);
	togglePayoutTable(false);
	playSound('soundStart');
	playSoundLoop('soundDrum');
	setSoundLoopVolume('soundDrum', .4);
	setupTubes();

	//memberpayment
	if(typeof memberData != 'undefined' && memberSettings.enableMembership){
		playerData.credit = memberData.point;
		updateGameStats();

		if(!checkMemberGameType()){
			goMemberPage('user');
		}
	}
}

function resizeGameLayout(){
	if(viewport.isLandscape){
		buttonBetContainer.scaleX = buttonBetContainer.scaleY = 1;
		buttonPlayContainer.scaleX = buttonPlayContainer.scaleY = 1;
		buttonAuto.scaleX = buttonAuto.scaleY = 1;
		buttonClear.scaleX = buttonClear.scaleY = 1;
		buttonPlay.scaleX = buttonPlay.scaleY = 1;

		buttonBetContainer.x = canvasW/100 * 20;
		buttonBetContainer.y = canvasH/100 * 83;

		buttonPlayContainer.x = buttonBetContainer.x + 230;
		buttonPlayContainer.y = buttonBetContainer.y;

		buttonAuto.x = buttonPlayContainer.x + 205;
		buttonAuto.y = buttonPlayContainer.y;

		buttonClear.x = buttonAuto.x + 180;
		buttonClear.y = buttonAuto.y;

		buttonPlay.x = buttonClear.x + 180;
		buttonPlay.y = buttonClear.y;

		gameTableContainer.visible = true;
		gameTableContainerP.visible = false;
		gameTableContainer.x = canvasW/100 * 11;
		gameTableContainer.y = canvasH/100 * 15;

		gameNumberTopContainer.x = canvasW/100 * 30;
		gameNumberTopContainer.y = canvasH/100 * 18;

		gameNumberBottomContainer.x = canvasW/100 * 30;
		gameNumberBottomContainer.y = canvasH/100 * 52;

		drumContainer.x = canvasW/100 * 81;
		drumContainer.y = canvasH/100 * 26;
		drumContainer.scaleX = drumContainer.scaleY = 1;

		pipeContainer.visible = true;
		pipeContainerP.visible = false;
		pipeContainer.x = canvasW/100 * 81;
		pipeContainer.y = canvasH/100 * 32;

		statusContainer.scaleX = statusContainer.scaleY = 1;
		statusContainer.x = canvasW/100 * 50;
		statusContainer.y = canvasH/100 * 47;
	}else{
		buttonBetContainer.scaleX = buttonBetContainer.scaleY = .9;
		buttonPlayContainer.scaleX = buttonPlayContainer.scaleY = .9;
		buttonAuto.scaleX = buttonAuto.scaleY = .9;
		buttonClear.scaleX = buttonClear.scaleY = .9;
		buttonPlay.scaleX = buttonPlay.scaleY = .9;

		buttonBetContainer.x = canvasW/100 * 37;
		buttonBetContainer.y = canvasH/100 * 84;

		buttonPlayContainer.x = buttonBetContainer.x + 205;
		buttonPlayContainer.y = buttonBetContainer.y;

		buttonAuto.x = canvasW/100 * 29;
		buttonAuto.y = canvasH/100 * 90.5;

		buttonClear.x = buttonAuto.x + 160;
		buttonClear.y = buttonAuto.y;

		buttonPlay.x = buttonClear.x + 160;
		buttonPlay.y = buttonClear.y;

		gameTableContainer.visible = false;
		gameTableContainerP.visible = true;
		gameTableContainerP.x = canvasW/100 * 13;
		gameTableContainerP.y = canvasH/100 * 10;

		gameNumberTopContainer.x = canvasW/100 * 16.5;
		gameNumberTopContainer.y = canvasH/100 * 23;

		gameNumberBottomContainer.x = canvasW/100 * 16.5;
		gameNumberBottomContainer.y = canvasH/100 * 47;

		drumContainer.x = canvasW/100 * 31;
		drumContainer.y = canvasH/100 * 74;
		drumContainer.scaleX = drumContainer.scaleY = .9;

		pipeContainer.visible = false;
		pipeContainerP.visible = true;
		pipeContainerP.x = canvasW/100 * 36;
		pipeContainerP.y = canvasH/100 * 74;
		
		statusContainer.scaleX = statusContainer.scaleY = .8;
		statusContainer.x = canvasW/100 * 50;
		statusContainer.y = canvasH/100 * 43.5;
	}
}

 /*!
 * 
 * STOP GAME - This is the function that runs to stop play game
 * 
 */
function stopGame(){
	gameData.paused = true;
	pipeBallsContainer.removeAllChildren();
	pipeBallsContainerP.removeAllChildren();
	stopSoundLoop('soundDrum');
	TweenMax.killAll(false, true, false);
}

function saveGame(score){
	if ( typeof toggleScoreboardSave == 'function' ) { 
		$.scoreData.score = score;
		if(typeof type != 'undefined'){
			$.scoreData.type = type;	
		}
		toggleScoreboardSave(true);
	}
}

 /*!
 * 
 * SHOW GAME STATUS - This is the function that runs to show game status
 * 
 */
function showGameStatus(con){
	statusTxt.text = '';
	animateBlink(statusContainer, .5);

	if(con == 'select'){
		statusTxt.text = textDisplay.selectNumbers.replace('[NUMBER]', playerData.play);
	}else if(con == 'playing'){
		statusTxt.text = textDisplay.playing;
	}else if(con == 'notenoughcredit'){
		statusTxt.text = textDisplay.notEnoughCredit;
	}else if(con == 'nocredit'){
		statusTxt.text = textDisplay.noCredit;
	}else if(con == 'win'){
		statusTxt.text = textDisplay.revealWin.replace('[NUMBER]', addCommas(playerData.win));
	}else if(con == 'nowin'){
		statusTxt.text = textDisplay.revealNoWin;
	}
}

function animateBlink(obj, alpha){
	var alphaNum = alpha == undefined ? .5 : alpha;
	obj.visible = true;
	obj.alpha = alphaNum;
	TweenMax.to(obj, .3, {alpha:1, overwrite:true, onComplete:function(){
		TweenMax.to(obj, .3, {alpha:alphaNum, overwrite:true, onComplete:animateBlink, onCompleteParams:[obj, alpha]});	
	}});
}

 /*!
 * 
 * RESET NUMBERS - This is the function that runs to reset numbers
 * 
 */
function resetNumbers(con){
	if(gameData.playing || gameData.complete){
		return;
	}

	if(con){
		gameData.numbers = [];
		gameData.playNumbers = [];
		showGameStatus('select');
		updateGameStats();
		resetPaytableHighlight();
	}
	
	for(var n=0; n<80; n++){
		$.buttons['number'+(n+1)].numberSelect.alpha = 1;
		if(con){
			$.buttons['number'+(n+1)].numberSelect.visible = false;
		}
		$.buttons['number'+(n+1)].numberHit.visible = false;
		$.buttons['number'+(n+1)].numberWin.visible = false;
		$.buttons['number'+(n+1)].ballContainer.removeAllChildren();
	}
}

 /*!
 * 
 * AUTO SELECT NUMBERS - This is the function that runs to auto select numbers
 * 
 */
function autoSelectNumbers(){
	if(gameData.playing || gameData.complete){
		playSound('soundError');
		return;
	}

	playSound('soundAuto');
	resetNumbers(true);
	shuffle(gameData.resultNumbers);
	for(var n=0; n<playerData.play; n++){
		var thisNumber = gameData.resultNumbers[n];
		$.buttons['number'+thisNumber].numberSelect.visible = true;
		gameData.numbers.push($.buttons['number'+thisNumber].number);
	}
	updateGameStats();
}

 /*!
 * 
 * SELECT NUMBER - This is the function that runs to select number
 * 
 */
function selectPlayNumber(obj){
	if(gameData.playing || gameData.complete){
		return;
	}else{
		resetNumbers(false);
	}

	if(obj.numberSelect.visible){
		playSound('soundButton');
		obj.numberSelect.visible = false;
		gameData.numbers.splice(gameData.numbers.indexOf(obj.number), 1);
	}else{
		if(gameData.numbers.length < gameData.maxPlay){
			playSound('soundButton');
			obj.numberSelect.visible = true;
			gameData.numbers.push(obj.number);

			for(var n=0; n<prizeSettings.length; n++){
				if(gameData.numbers.length == prizeSettings[n].play && prizeSettings[n].play > playerData.play){
					gameData.playIndex = n;
				}
			}

			playerData.play = prizeSettings[gameData.playIndex].play;
			updatePaytable();
		}else{
			playSound('soundError');
		}

		showGameStatus('select');
	}

	resetPaytableHighlight();
	updateGameStats();
}

 /*!
 * 
 * TOGGLE BET - This is the function that runs to toggle bet
 * 
 */
function toggleGameBet(con){
	if(gameData.playing || gameData.complete){
		playSound('soundError');
		return;
	}

	playSound('soundButton');
	if(con){
		gameData.betIndex++;
		gameData.betIndex = gameData.betIndex > gameSettings.betOptions.length-1 ? gameSettings.betOptions.length-1 : gameData.betIndex;
	}else{
		gameData.betIndex--;
		gameData.betIndex = gameData.betIndex < 0 ? 0 : gameData.betIndex;
	}

	playerData.bet = gameSettings.betOptions[gameData.betIndex];
	resetNumbers(false);
	updateGameStats();
}

 /*!
 * 
 * TOGGLE PLAY - This is the function that runs to toggle play
 * 
 */
function toggleGamePlay(con){
	if(gameData.playing || gameData.complete){
		playSound('soundError');
		return;
	}

	playSound('soundButton');
	if(con){
		gameData.playIndex++;
		gameData.playIndex = gameData.playIndex > prizeSettings.length-1 ? prizeSettings.length-1 : gameData.playIndex;
	}else{
		gameData.playIndex--;
		gameData.playIndex = gameData.playIndex < 0 ? 0 : gameData.playIndex;
	}

	playerData.play = prizeSettings[gameData.playIndex].play;
	resetNumbers(false);
	updateGameStats();
	updatePaytable();
	showGameStatus('select');

	if(!con){
		for(var n=0; n<gameData.maxPlay; n++){
			if(gameData.numbers.length > playerData.play){
				var thisNumber = $.buttons['number'+gameData.numbers[gameData.numbers.length-1]];
				thisNumber.numberSelect.visible = false;
				gameData.numbers.splice(gameData.numbers.length-1, 1);
			}
		}
	}
}

/*!
 * 
 * PLAY NUMBERS - This is the function that runs to play numbers
 * 
 */
function tryPlayNumbers() {
    if (gameData.playing) {
        playSound('soundError');
        return;
    }

    getPlayerId().then(playerId => {
        if (!playerId) {
            console.error("No player logged in!");
            return;
        }

        let betAmount = playerData.bet;
        let newBalance = gameSettings.credit - betAmount;  
        if (newBalance < 0) newBalance = 0; 

        console.log("New balance before update:", newBalance, "Bet Amount:", betAmount);

        // Update balance and then execute the game logic
        updatePlayerBalance(playerId, newBalance)
            .then(() => {
                playNumbers(); // 🔹 Play the game after balance is updated

                // 🛠️ Fix: Ensure game state updates after play
                setTimeout(() => {
                    updateGameResults(); // 🔹 Update winnings or game result logic
                }, 500); // Delay to ensure game play execution before results update
            })
            .catch(error => console.error("Failed to update balance:", error));

        playSound('soundPlay');
    });
}

function updateGameResults() {
    // console.log("Updating game results...");

    // console.log("Final game credit before DB update:", gameSettings.credit);

    getPlayerId().then(playerId => {
        if (!playerId) {
            // console.error("No player logged in!");
            return;
        }

        updatePlayerBalance(playerId, gameSettings.credit) 
            // .then(() => console.log("Final balance updated successfully in DB!"))
            // .catch(error => console.error("Failed to update final balance:", error));
    });
}




function checkWinLoss() {
    if (!gameData.playing) return; 

    let matchedCount = 0;
    let drawnNumbers = gameData.drawnNumbers; 
    let selectedNumbers = gameData.playNumbers;

    selectedNumbers.forEach(num => {
        if (drawnNumbers.includes(num)) {
            matchedCount++;
        }
    });

    let winAmount = 0;
    for (let prize of prizeSettings[gameData.playIndex].paytable) {
        if (prize.matches === matchedCount) {
            winAmount = prize.payout * playerData.bet;
            break;
        }
    }

    gameData.result = winAmount > 0;
    gameData.win = winAmount;
    playerData.win = winAmount;
    playerData.totalWin += winAmount;
    playerData.credit += winAmount;

    updateGameStats(); 

    // Send updated balance to Laravel API
    let playerId = memberData?.id || null;
    if (playerId) {
        let newBalance = playerData.credit; // Get updated credit

		updatePlayerBalance(playerId, newBalance)
		.then(() => console.log("Balance updated successfully"))
		.catch(error => console.error("Failed to update balance:", error));
	
    }

    // Play sound based on win/loss
    if (gameData.result) {
        playSound('soundWin');
    } else {
        playSound('soundLose');
    }
	return "Function executed successfully!";
}

function playNumbers(){
	//memberpayment
	if(typeof memberData != 'undefined' && memberSettings.enableMembership && !memberData.ready){
		return;
	}

	if(gameData.numbers.length == playerData.play && !gameData.playing && !gameData.complete){
		resetPaytableHighlight();

		var newCredit = playerData.credit - playerData.bet;
		if(newCredit >= 0){
			playSound('soundPlay');
			playerData.win = 0;
			playerData.credit -= playerData.bet;
			updateGameStats();

			showGameStatus('playing');
			resetNumbers(false);
			gameData.playing = true;
			gameData.playNumbers = gameData.numbers.slice();
			gameData.hits = 0;
			gameData.win = 0;

			//memberpayment
			if(typeof memberData != 'undefined' && memberSettings.enableMembership){
				getUserResult("proceedRevealNumbers", {numbers:gameData.playNumbers, bet:gameData.betIndex});
			}else{
				proceedRevealNumbers();
			}
		}else{
			playSound('soundError');
			showGameStatus('notenoughcredit');
		}
	}else{
		playSound('soundError');
	}
}

function proceedRevealNumbers(result){
	if(result != undefined){
		gameData.revealNumbers = result.numbers;
	}else{
		if(gameData.revealNumbers.length == 0){
			if(gameSettings.enablePercentage){
				createPercentage();
				getResultOnPercent();
			}else{
				gameData.revealNumbers = getRandomResult(true);
			}
		}
	}

	if(pipeBallsContainer.numChildren > 0){
		removeRevealNumbers();
	}else{
		revealNumbers();
	}
}

function removeRevealNumbers(){
	playSound('soundPipe');
	gameData.removeCount = 0;
	gameData.removeMax = pipeBallsContainer.numChildren;
	for (var n= 0; n<pipeBallsContainer.numChildren; n++) {
		var thisBall = pipeBallsContainer.getChildAt(n);
		var distanceNum = getDistance(thisBall.x, thisBall.y, 0, 0);
		TweenMax.to(thisBall, getDuration(distanceNum, 1000), {y:0, overwrite:true, onComplete:removeRevealNumbersComplete});
	}

	for (var n= 0; n<pipeBallsContainerP.numChildren; n++) {
		var thisBall = pipeBallsContainerP.getChildAt(n);
		var distanceNum = getDistance(thisBall.x, thisBall.y, 0, 0);
		TweenMax.to(thisBall, getDuration(distanceNum, 1000), {y:0, overwrite:true});
	}
}

function removeRevealNumbersComplete(){
	gameData.removeCount++;
	if(gameData.removeCount >= gameData.removeMax){
		revealNumbers();
	}
}

function getDuration(distance, pixelsPerSecond){
	var duration = distance / pixelsPerSecond;
	return duration;
}

 /*!
 * 
 * REVEAL NUMBER - This is the function that runs to reveal numbers
 * 
 */
function setupTubes(){
	gameData.totalTubes = 1;
	if(gameData.maxPlay > 5 && gameData.maxPlay <= 10){
		gameData.totalTubes = 2;
	}else if(gameData.maxPlay > 10){
		gameData.totalTubes = 3;
	}

	var tubeSpace = 54;
	var tubesX = ((gameData.totalTubes-1) * tubeSpace);
	tubesX = -(tubesX/2);

	for(var n=0; n<3; n++){
		$.tubes[n].visible = false;
		$.tubes['p'+n].visible = false;

		if(n < gameData.totalTubes){
			$.tubes[n].visible = true;
			$.tubes['p'+n].visible = true;
			$.tubes[n].x = $.tubes['p'+n].x = tubesX;
			tubesX += tubeSpace;
		}
	}
}

function revealNumbers(){
	setSoundLoopVolume('soundDrum', 1);
	
	for(var n=0; n<3; n++){
		$.tubes[n].dropCount = 0;
		$.tubes[n].dropY = $.tubes[n].image.naturalHeight;

		$.tubes['p'+n].dropCount = 0;
		$.tubes['p'+n].dropY = $.tubes['p'+n].image.naturalHeight;
	}
	gameData.dropTube = 0;
	gameData.revealCount = 0;

	var delayNum = 0;
	for(var n=0; n<gameData.revealNumbers.length; n++){
		dropBall(gameData.revealNumbers[n], gameData.dropTube, delayNum);
		delayNum += .2;
		gameData.dropTube++;
		gameData.dropTube = gameData.dropTube > gameData.totalTubes-1 ? 0 : gameData.dropTube;
	}

}

function createBall(number, con){
	var newBall = new createjs.Container();
	newBall.tween = {};
	var bgBallWhite = new createjs.Bitmap(loader.getResult('bgBall'+gameData.resultAssets[number-1]));
	centerReg(bgBallWhite);
	var itemBallH = new createjs.Bitmap(loader.getResult('itemBallH'));
	centerReg(itemBallH);
	var bgDim = new createjs.Bitmap(loader.getResult('itemBallDim'));
	centerReg(bgDim);
	bgDim.alpha = 0;

	var bgBall = new createjs.Bitmap(loader.getResult('itemBallWhite'));
	bgBall.regX = gameSettings.ballRadius/2;
	bgBall.regY = gameSettings.ballRadius/2;

	var ballMask = new createjs.Shape();
	ballMask.graphics.beginFill('red').drawCircle(0, 0, gameSettings.ballRadius/2);
	bgBall.mask = ballMask;

	var numberTxt = new createjs.Text();
	numberTxt.font = "20px bebasregular";
	numberTxt.color = '#000';
	numberTxt.textAlign = "center";
	numberTxt.textBaseline='alphabetic';
	numberTxt.text = number;
	numberTxt.y = 7;

	newBall.rotation = randomIntFromInterval(-45,45);
	newBall.number = number;
	newBall.bgBall = bgBall;
	newBall.bgDim = bgDim;
	newBall.addChild(bgBallWhite, bgBall, itemBallH, bgDim, numberTxt);

	if(!con){
		numberTxt.text = '';
	}else{
		newBall.cache(-(gameSettings.ballRadius/2), -(gameSettings.ballRadius/2), gameSettings.ballRadius, gameSettings.ballRadius);
	}

	return newBall;
}

function dropBall(number, tube, delayNum){
	var newBall = createBall(number, true);
	newBall.rotation = randomIntFromInterval(-45,45);
	pipeBallsContainer.addChild(newBall);

	var targetTube = $.tubes[tube];
	if(targetTube.dropCount == 0){
		targetTube.dropY -= (gameSettings.ballRadius/2) + 3;
	}else{
		targetTube.dropY -= gameSettings.ballRadius;
	}
	targetTube.dropY = targetTube.dropY < 0 ? 0 : targetTube.dropY;
	
	targetTube.dropCount++;
	newBall.x = targetTube.x;
	TweenMax.to(newBall.tween, .5, {delay:delayNum, onComplete:dropBallReveal, onCompleteParams:[newBall]});
	TweenMax.to(newBall, 1, {delay:delayNum, y:targetTube.dropY, ease:Bounce.easeOut, onComplete:dropBallComplete, onCompleteParams:[newBall]});

	var newBallP = createBall(number, true);
	newBallP.rotation = randomIntFromInterval(90+-45,90+45);
	pipeBallsContainerP.addChild(newBallP);

	var targetTube = $.tubes['p'+tube];
	if(targetTube.dropCount == 0){
		targetTube.dropY -= (gameSettings.ballRadius/2) + 3;
	}else{
		targetTube.dropY -= gameSettings.ballRadius;
	}
	targetTube.dropY = targetTube.dropY < 0 ? 0 : targetTube.dropY;
	
	targetTube.dropCount++;
	newBallP.x = targetTube.x;
	TweenMax.to(newBallP, 1, {delay:delayNum, y:targetTube.dropY, ease:Bounce.easeOut});
}

function dropBallReveal(newBall){
	playSound('soundDrop');

	var thisNumber = $.buttons['number'+newBall.number];
	if(thisNumber.numberSelect.visible){
		gameData.hits++;
		playSound('soundHitWin');
		thisNumber.numberWin.visible = true;
		thisNumber.numberSelect.alpha = 0;
	}else{
		thisNumber.numberHit.visible = true;
	}

	$.buttons['number'+newBall.number].ballContainer.removeAllChildren();

	var dropBall = newBall.clone(true);
	dropBall.alpha = 1;
	dropBall.cache(-(gameSettings.ballRadius/2), -(gameSettings.ballRadius/2), gameSettings.ballRadius, gameSettings.ballRadius);
	dropBall.x = 0;
	dropBall.y = -50;
	$.buttons['number'+newBall.number].ballContainer.addChild(dropBall);
	TweenMax.to(dropBall, .5, {x:0, y:0, rotation:0, ease:Bounce.easeOut});
}

function dropBallComplete(){
	gameData.revealCount++;
	if(gameData.revealCount >= gameData.revealNumbers.length){
		setSoundLoopVolume('soundDrum', .4);
		for(var n=0; n<prizeSettings[gameData.playIndex].paytable.length; n++){
			$.paytable['highlight' + n].visible = false;
			$.paytable['highlightP' + n].visible = false;
			if(gameData.hits == prizeSettings[gameData.playIndex].paytable[n].hits){
				$.paytable['highlight' + n].visible = true;
				$.paytable['highlightP' + n].visible = true;
				animateBlink($.paytable['highlight' + n], .5);
				animateBlink($.paytable['highlightP' + n], .5);
				playerData.win = prizeSettings[gameData.playIndex].paytable[n].prize;
			}
		}

		if(playerData.win > 0){
			playSound('soundWin');
			playerData.win = playerData.bet * playerData.win;
			playerData.totalWin += playerData.win;
			playerData.credit += playerData.win;
			gameSettings.credit += playerData.win;
			updateGameResults();
			showGameStatus('win');
			adjustPaytable();
		}else{
			playSound('soundNoWin');
			showGameStatus('nowin');
		}

		updateGameStats();
		gameData.playing = false;
		gameData.result = true;
		gameData.revealNumbers = [];

		if(playerData.credit <= 0){
			gameData.complete = true;
			endGame();
		}

		//memberpayment
		if(typeof memberData != 'undefined' && memberSettings.enableMembership){
			var returnPoint = {chance:0, point:playerData.credit, score:0};
			matchUserResult(undefined, returnPoint);
		}
	}
}

/*!
 * 
 * RANDOM RESULT - This is the function that runs to get random result
 * 
 */
function getRandomResult(prize){
	var resultArr = [];
	shuffle(gameData.resultNumbers);
	for(var n=0; n<gameData.resultNumbers.length; n++){
		if(prize){
			resultArr.push(gameData.resultNumbers[n]);
		}else{
			if(gameData.playNumbers.indexOf(gameData.resultNumbers[n]) == -1){
				resultArr.push(gameData.resultNumbers[n]);
			}
		}

		if(resultArr.length == playerData.play){
			n = gameData.resultNumbers.length;
		}
	}

	return resultArr;
}

/*!
 * 
 * PERCENTAGE - This is the function that runs to create result percentage
 * 
 */
function createPercentage(){
	gameData.percentageArray = [];

	var totalPercent = 0;
	for(var n=0; n<prizeSettings[gameData.playIndex].paytable.length; n++){
		var percent = prizeSettings[gameData.playIndex].paytable[n].percent;
		if(!isNaN(percent)){
			if(percent > 0){
				totalPercent += percent;
				for(var p=0; p<percent; p++){
					gameData.percentageArray.push(n);
				}
			}
		}
	}
	
	var noResultPercent = 100 - totalPercent;
	for(var n=0; n<noResultPercent; n++){
		gameData.percentageArray.push(-1);
	}
}

function getResultOnPercent(){
	gameData.revealNumbers = getRandomResult(false);
	shuffle(gameData.percentageArray);
	shuffle(gameData.playNumbers);

	var percentIndex = gameData.percentageArray[0];
	if(percentIndex != -1){
		shuffle(gameData.playNumbers);
		for(var n=0; n<prizeSettings[gameData.playIndex].paytable[percentIndex].hits; n++){
			gameData.revealNumbers[n] = gameData.playNumbers[n];
		}
		shuffle(gameData.revealNumbers);
	}
}

 /*!
 * 
 * UPDATE STATS - This is the function that runs to update stats
 * 
 */
function updateGameStats(){
	betTxt.text = textDisplay.buttonBet.replace('[NUMBER]', addCommas(playerData.bet));
	playTxt.text = textDisplay.buttonPlay.replace('[NUMBER]', playerData.play);

	TweenMax.to(tweenData, .2, {bet:gameData.numbers.length, onUpdate:function(){
		tableBetAmountTxt.text = Math.floor(tweenData.bet);
		tableBetAmountPTxt.text = Math.floor(tweenData.bet);
	}});
	TweenMax.to(tweenData, .5, {win:playerData.win, onUpdate:function(){
		tableWinAmountTxt.text = textDisplay.currency + addCommas(Math.floor(tweenData.win));
		tableWinAmountPTxt.text = textDisplay.currency + addCommas(Math.floor(tweenData.win));
	}});
	TweenMax.to(tweenData, .5, {credit:playerData.credit, onUpdate:function(){
		tableCreditAmountTxt.text = textDisplay.currency + addCommas(Math.floor(tweenData.credit));
		tableCreditAmountPTxt.text = textDisplay.currency + addCommas(Math.floor(tweenData.credit));
	}});
}

/*!
 * 
 * UPDATE PAYTABLE - This is the function that runs to update paytable
 * 
 */
function updatePaytable(){
	gameTablePrizeContainer.removeAllChildren();
	gameTablePrizeContainerP.removeAllChildren();
	
	var pos = {y:70, space:28};
	for(var n=0; n<prizeSettings[gameData.playIndex].paytable.length; n++){
		$.paytable['highlight' + n] = new createjs.Bitmap(loader.getResult('itemHighlight'));
		centerReg($.paytable['highlight' + n]);
		$.paytable['highlight' + n].x = 102;
		$.paytable['highlight' + n].y = pos.y-5;
		$.paytable['highlight' + n].visible = false;

		$.paytable['hits' + n] = new createjs.Text();
		$.paytable['hits' + n].font = "20px montheavy_demo";
		$.paytable['hits' + n].color = '#fff';
		$.paytable['hits' + n].textAlign = "left";
		$.paytable['hits' + n].textBaseline='alphabetic';
		$.paytable['hits' + n].text = prizeSettings[gameData.playIndex].paytable[n].hits;
		$.paytable['hits' + n].x = tableHitsTxt.x;

		$.paytable['prize' + n] = new createjs.Text();
		$.paytable['prize' + n].font = "20px montheavy_demo";
		$.paytable['prize' + n].color = '#fff';
		$.paytable['prize' + n].textAlign = "right";
		$.paytable['prize' + n].textBaseline='alphabetic';
		$.paytable['prize' + n].text = textDisplay.currency + addCommas(prizeSettings[gameData.playIndex].paytable[n].prize);
		$.paytable['prize' + n].x = tablePlaysTxt.x;

		$.paytable['hits' + n].y = $.paytable['prize' + n].y = pos.y;
		pos.y += pos.space;

		gameTablePrizeContainer.addChild($.paytable['highlight' + n], $.paytable['hits' + n], $.paytable['prize' + n]);
	}

	var pos = {y:0, space:28};
	for(var n=0; n<prizeSettings[gameData.playIndex].paytable.length; n++){
		$.paytable['highlightP' + n] = new createjs.Bitmap(loader.getResult('itemHighlight'));
		centerReg($.paytable['highlightP' + n]);
		$.paytable['highlightP' + n].x = 73;
		$.paytable['highlightP' + n].y = pos.y-5;
		$.paytable['highlightP' + n].visible = false;

		$.paytable['hitsP' + n] = new createjs.Text();
		$.paytable['hitsP' + n].font = "20px montheavy_demo";
		$.paytable['hitsP' + n].color = '#fff';
		$.paytable['hitsP' + n].textAlign = "left";
		$.paytable['hitsP' + n].textBaseline='alphabetic';
		$.paytable['hitsP' + n].text = prizeSettings[gameData.playIndex].paytable[n].hits;

		$.paytable['prizeP' + n] = new createjs.Text();
		$.paytable['prizeP' + n].font = "20px montheavy_demo";
		$.paytable['prizeP' + n].color = '#fff';
		$.paytable['prizeP' + n].textAlign = "right";
		$.paytable['prizeP' + n].textBaseline='alphabetic';
		$.paytable['prizeP' + n].text = textDisplay.currency + addCommas(prizeSettings[gameData.playIndex].paytable[n].prize);
		$.paytable['prizeP' + n].x = 146;

		$.paytable['hitsP' + n].y = $.paytable['prizeP' + n].y = pos.y;
		pos.y += pos.space;
		itemTableExpand.y = pos.y;
		gameTablePrizeContainerP.totalH = pos.y;

		gameTablePrizeContainerP.addChild($.paytable['highlightP' + n], $.paytable['hitsP' + n], $.paytable['prizeP' + n]);
	}

	adjustPaytable();
}

function adjustPaytable(){
	buttonExpand.visible = true;
	if(prizeSettings[gameData.playIndex].paytable.length == 1){
		buttonExpand.visible = false;
	}

	gameTablePrizeContainerP.y = 65;
	if(itemTableExpand.visible){
		itemTableExpand.y = 65 + gameTablePrizeContainerP.totalH;
		buttonExpand.y = 75 + gameTablePrizeContainerP.totalH;
		gameTablePrizeContainerP.mask = tableExpandMask;
	}else{
		for(var n=0; n<prizeSettings[gameData.playIndex].paytable.length; n++){
			if($.paytable['highlightP' + n].visible){
				gameTablePrizeContainerP.y -= (n * 28);
			}
		}
		gameTablePrizeContainerP.mask = tableMask;
	}
}

function togglePayoutTable(con){
	if(con == undefined){
		con = itemTableExpand.visible == true ? false : true;
	}

	itemTableExpand.visible = con;
	if(con){
		buttonExpand.rotation = 90;
	}else{
		buttonExpand.rotation = -90;
		buttonExpand.y = 90;
	}

	adjustPaytable();
}

function resetPaytableHighlight(){
	if(gameData.result){
		gameData.result = false;
		updatePaytable();
	}
}

/*!
 * 
 * UPDATE GAME - This is the function that runs to loop game update
 * 
 */
function updateGame(){
	if(!gameData.paused){
		for(var n=0; n<80; n++){
			if($.buttons['number'+(n+1)].numberWin.visible){
				$.buttons['number'+(n+1)].numberWin.alpha = blinkData.alpha;
			}
		}

		for(var n=0; n<prizeSettings[gameData.playIndex].paytable.length; n++){
			if($.paytable['highlight' + n].visible){
				$.paytable['highlight' + n].alpha = blinkData.alpha;
			}
			if($.paytable['highlightP' + n].visible){
				$.paytable['highlightP' + n].alpha = blinkData.alpha;
			}
		}

		for (var n= 0; n<pipeBallsContainer.numChildren; n++) {
			var thisBall = pipeBallsContainer.getChildAt(n);
			if(gameData.playNumbers.indexOf(thisBall.number) != -1){
				thisBall.alpha = blinkData.alpha;
			}
		}

		loopDrumBalls();
	}
}

/*!
 * 
 * DRUM BALLS - This is the function that runs to animate drum balls
 * 
 */
function buildDrumBalls(){
	rotateData.column = 4;
	rotateData.row = 5;
	rotateData.drumGap = 100 / rotateData.row;

	shuffle(gameData.resultNumbers);
	var numberIndex = 0;

	for(var r=0; r<rotateData.row; r++){
		for(var c=0; c<rotateData.column; c++){
			$.balls[r+'_'+c] = createBall(gameData.resultNumbers[numberIndex], false);
			numberIndex++;

			$.balls[r+'_'+c].angle = $.balls[r+'_'+c].oriAngle = (r * ((Math.PI * 2) / rotateData.row));
			$.balls[r+'_'+c].offsetX = $.balls[r+'_'+c].newOffsetX = randomIntFromInterval(-80,80);
			$.balls[r+'_'+c].offsetY = $.balls[r+'_'+c].newOffsetY = randomIntFromInterval(-20,20);
			$.balls[r+'_'+c].rotateX = 0;
			$.balls[r+'_'+c].rotateY = 0;
			$.balls[r+'_'+c].rotateSpeedX = randomIntFromInterval(-2,2);
			$.balls[r+'_'+c].rotateSpeedY = randomIntFromInterval(-2,2);
			$.balls[r+'_'+c].timer = randomIntFromInterval(50,100);
			$.balls[r+'_'+c].timerRotate = randomIntFromInterval(30,50);
			drumBallsContainer.addChild($.balls[r+'_'+c]);
		}
	}
}

function loopDrumBalls(){
	var drumSpeed = gameData.playing == false ? rotateData.normalSpeed : rotateData.revealSpeed;
	TweenMax.to(rotateData, 1, {speed:drumSpeed});
	rotateData.angle += rotateData.speed;
	rotateData.angle = rotateData.angle > (Math.PI * 2) ? 0 : rotateData.angle;

	var sortArray = [];
	for(var r=0; r<rotateData.row; r++){
		for(var c=0; c<rotateData.column; c++){
			var currentAngle = $.balls[r+'_'+c].angle;
			var posX = Math.cos(currentAngle) * rotateData.radiusX;
			var posY = Math.sin(currentAngle) * rotateData.radiusY;

			var currentScale = Math.cos(currentAngle) * rotateData.depth;
			var scale = (currentScale / rotateData.radiusY) + rotateData.scale;
			sortArray.push({r:r, c:c, scale:scale});

			if($.balls[r+'_'+c].timer > 0){
				$.balls[r+'_'+c].timer--;
			}else{
				$.balls[r+'_'+c].timer = randomIntFromInterval(50,100);
				$.balls[r+'_'+c].newOffsetX = randomIntFromInterval(-80,80);
				$.balls[r+'_'+c].newOffsetY = randomIntFromInterval(-20,20);
			}
			TweenMax.to($.balls[r+'_'+c], 4, {offsetX:$.balls[r+'_'+c].newOffsetX, offsetY:$.balls[r+'_'+c].newOffsetY});
			
			if($.balls[r+'_'+c].timerRotate > 0){
				$.balls[r+'_'+c].timerRotate--;
			}else{
				$.balls[r+'_'+c].timerRotate = randomIntFromInterval(30,50);
				$.balls[r+'_'+c].rotateSpeedX = randomIntFromInterval(-2,2);
				$.balls[r+'_'+c].rotateSpeedY = randomIntFromInterval(-2,2);
			}

			$.balls[r+'_'+c].bgBall.x += $.balls[r+'_'+c].rotateSpeedX;
			$.balls[r+'_'+c].bgBall.y += $.balls[r+'_'+c].rotateSpeedY;

			$.balls[r+'_'+c].bgBall.x = $.balls[r+'_'+c].bgBall.x < -gameSettings.ballRadius ? 0 : $.balls[r+'_'+c].bgBall.x;
			$.balls[r+'_'+c].bgBall.x = $.balls[r+'_'+c].bgBall.x > 0 ? -gameSettings.ballRadius : $.balls[r+'_'+c].bgBall.x;
			$.balls[r+'_'+c].bgBall.y = $.balls[r+'_'+c].bgBall.y < -gameSettings.ballRadius ? 0 : $.balls[r+'_'+c].bgBall.y;
			$.balls[r+'_'+c].bgBall.y = $.balls[r+'_'+c].bgBall.y > 0 ? -gameSettings.ballRadius : $.balls[r+'_'+c].bgBall.y;

			$.balls[r+'_'+c].x = posX + $.balls[r+'_'+c].offsetX;
			$.balls[r+'_'+c].y = posY + $.balls[r+'_'+c].offsetY;
			$.balls[r+'_'+c].scaleX = $.balls[r+'_'+c].scaleY = scale;
			$.balls[r+'_'+c].bgDim.alpha = Math.abs(1 - scale);
			$.balls[r+'_'+c].angle = $.balls[r+'_'+c].oriAngle + rotateData.angle;
		}
	}

	sortOnObject(sortArray, 'scale', false);
	for(var n=0; n<sortArray.length; n++){
		drumBallsContainer.setChildIndex($.balls[sortArray[n].r+'_'+sortArray[n].c], n);
	}
}

/*!
 * 
 * END GAME - This is the function that runs for game end
 * 
 */
function endGame(){
	playSound('soundEnd');
	showGameStatus('nocredit');
	TweenMax.to(gameContainer, 3, {overwrite:true, onComplete:function(){
		gameData.paused = true;
		goPage('result');
	}});
}

/*!
 * 
 * OPTIONS - This is the function that runs to toggle options
 * 
 */

function toggleOption(){
	if(optionsContainer.visible){
		optionsContainer.visible = false;
	}else{
		optionsContainer.visible = true;
	}
}


/*!
 * 
 * OPTIONS - This is the function that runs to mute and fullscreen
 * 
 */
function toggleSoundMute(con){
	buttonSoundOff.visible = false;
	buttonSoundOn.visible = false;
	toggleSoundInMute(con);
	if(con){
		buttonSoundOn.visible = true;
	}else{
		buttonSoundOff.visible = true;	
	}
}

function toggleMusicMute(con){
	buttonMusicOff.visible = false;
	buttonMusicOn.visible = false;
	toggleMusicInMute(con);
	if(con){
		buttonMusicOn.visible = true;
	}else{
		buttonMusicOff.visible = true;	
	}
}

function toggleFullScreen() {
  if (!document.fullscreenElement &&    // alternative standard method
      !document.mozFullScreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement ) {  // current working methods
    if (document.documentElement.requestFullscreen) {
      document.documentElement.requestFullscreen();
    } else if (document.documentElement.msRequestFullscreen) {
      document.documentElement.msRequestFullscreen();
    } else if (document.documentElement.mozRequestFullScreen) {
      document.documentElement.mozRequestFullScreen();
    } else if (document.documentElement.webkitRequestFullscreen) {
      document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
    }
  } else {
    if (document.exitFullscreen) {
      document.exitFullscreen();
    } else if (document.msExitFullscreen) {
      document.msExitFullscreen();
    } else if (document.mozCancelFullScreen) {
      document.mozCancelFullScreen();
    } else if (document.webkitExitFullscreen) {
      document.webkitExitFullscreen();
    }
  }
}

/*!
 * 
 * SHARE - This is the function that runs to open share url
 * 
 */
function share(action){
	gtag('event','click',{'event_category':'share','event_label':action});
	
	var loc = location.href
	loc = loc.substring(0, loc.lastIndexOf("/") + 1);
	
	var title = '';
	var text = '';
	
	title = shareTitle.replace("[SCORE]", playerData.totalWin);
	text = shareMessage.replace("[SCORE]", playerData.totalWin);
	
	var shareurl = '';
	
	if( action == 'twitter' ) {
		shareurl = 'https://twitter.com/intent/tweet?url='+loc+'&text='+text;
	}else if( action == 'facebook' ){
		shareurl = 'https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(loc+'share.php?desc='+text+'&title='+title+'&url='+loc+'&thumb='+loc+'share.jpg&width=590&height=300');
	}else if( action == 'google' ){
		shareurl = 'https://plus.google.com/share?url='+loc;
	}else if( action == 'whatsapp' ){
		shareurl = "whatsapp://send?text=" + encodeURIComponent(text) + " - " + encodeURIComponent(loc);
	}
	
	window.open(shareurl);
}