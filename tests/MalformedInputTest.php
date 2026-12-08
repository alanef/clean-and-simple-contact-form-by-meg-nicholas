<?php
/**
 * Malformed form submissions fail validation cleanly instead of erroring.
 */

use PHPUnit\Framework\TestCase;

class MalformedInputTest extends TestCase {

	public function setUp(): void {
		parent::setUp();
		WP_Mock::setUp();

		WP_Mock::userFunction( 'get_option', array( 'times' => '0+', 'return' => array() ) );
		WP_Mock::userFunction( 'wp_unslash', array( 'times' => '0+', 'return_arg' => 0 ) );
		WP_Mock::userFunction( 'esc_html__', array( 'times' => '0+', 'return_arg' => 0 ) );
		$strict = function ( $value ) {
			strlen( $value ); // Strict, like WordPress on PHP 8.
			return $value;
		};
		WP_Mock::userFunction( 'sanitize_text_field', array( 'times' => '0+', 'return' => $strict ) );
		WP_Mock::userFunction( 'sanitize_email', array( 'times' => '0+', 'return' => $strict ) );
		WP_Mock::userFunction( 'sanitize_textarea_field', array( 'times' => '0+', 'return' => $strict ) );
		WP_Mock::userFunction( 'wp_verify_nonce', array( 'times' => '0+', 'return' => $strict ) );
		WP_Mock::userFunction( 'apply_filters', array( 'times' => '0+', 'return_arg' => 1 ) );
		WP_Mock::userFunction( 'absint', array( 'times' => '0+', 'return' => function ( $v ) { return abs( (int) $v ); } ) );

		$_SERVER['REQUEST_METHOD'] = 'POST';
		$_POST                     = array();
	}

	public function tearDown(): void {
		$_SERVER['REQUEST_METHOD'] = 'GET';
		$_POST                     = array();
		WP_Mock::tearDown();
		parent::tearDown();
	}

	public function fieldProvider() {
		return array(
			array( 'name', 'Name' ),
			array( 'email', 'Email' ),
			array( 'confirm-email', 'ConfirmEmail' ),
			array( 'email-sender', 'EmailToSender' ),
			array( 'message', 'Message' ),
			array( 'phone-number', 'PhoneNumber' ),
			array( 'contact-consent', 'ContactConsent' ),
		);
	}

	/**
	 * @dataProvider fieldProvider
	 */
	public function testArrayFieldIsTreatedAsEmpty( $field, $property ) {
		$_POST['cscf'] = array( $field => array( 'x' ) );

		$contact = new cscf_Contact();

		$this->assertSame( '', $contact->$property );
	}

	/**
	 * Positive control on the same path: a string field still arrives intact.
	 */
	public function testStringFieldStillSet() {
		$_POST['cscf'] = array( 'email' => 'a@example.com', 'name' => 'A' );

		$contact = new cscf_Contact();

		$this->assertSame( 'a@example.com', $contact->Email );
		$this->assertSame( 'A', $contact->Name );
	}

	/**
	 * A submission that leaves fields out validates against empty strings, not null.
	 */
	public function testMissingFieldsDefaultToEmptyString() {
		$_POST['cscf'] = array( 'name' => 'A' );

		$contact = new cscf_Contact();

		foreach ( array( 'Email', 'ConfirmEmail', 'Message', 'PhoneNumber' ) as $property ) {
			$this->assertSame( '', $contact->$property, $property );
		}
	}

	public function testArrayNonceFailsValidationCleanly() {
		$_POST['cscf']       = array( 'name' => 'A' );
		$_POST['cscf_nonce'] = array( 'x' );

		$contact = new cscf_Contact();

		$this->assertFalse( $contact->IsValid() );
	}

	public function testRestArrayFieldsAreTreatedAsEmpty() {
		$contact = new cscf_Contact();
		$contact->set_from_array( array( 'name' => array( 'x' ), 'email' => array( 'x' ), 'message' => 'm' ), null, true );

		$this->assertSame( '', $contact->Name );
		$this->assertSame( '', $contact->Email );
		$this->assertSame( 'm', $contact->Message );
	}
}
