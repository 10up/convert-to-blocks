const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

// The plugin loads build/editor.js (includes/ConvertToBlocks/Assets.php).
module.exports = {
	...defaultConfig,
	entry: {
		editor: path.resolve( process.cwd(), 'assets/js/editor', 'editor.js' ),
	},
};
