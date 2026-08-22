<?php

namespace MediaWiki\Extension\Quiz;

use MediaWiki\HookContainer\HookContainer;
use MediaWiki\Parser\Hook\ParserFirstCallInitHook;
use MediaWiki\Parser\Parser;

class Hooks implements
	ParserFirstCallInitHook
{
	public function __construct(
		private readonly HookContainer $hookContainer,
	) {
	}

	/**
	 * Register the extension with the WikiText parser.
	 * The tag used is <quiz>
	 * @param Parser $parser the wikitext parser
	 */
	public function onParserFirstCallInit( $parser ) {
		$parser->setHook( 'quiz', $this->renderQuiz( ... ) );
	}

	/**
	 * Call the quiz parser on an input text.
	 *
	 * @param string|null $input text between <quiz> and </quiz> tags, in quiz syntax.
	 * @param array $argv an array containing any arguments passed to the extension
	 * @param Parser $parser the wikitext parser.
	 *
	 * @return string An HTML quiz.
	 */
	private function renderQuiz( $input, $argv, $parser ) {
		$parser->getOutput()->updateCacheExpiry( 0 );
		$quiz = new Quiz( $argv, $parser, $this->hookContainer );
		return $quiz->parseQuiz( $input );
	}

}
