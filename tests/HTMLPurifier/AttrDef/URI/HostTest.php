<?php

// takes a URI formatted host and validates it


class HTMLPurifier_AttrDef_URI_HostTest extends HTMLPurifier_AttrDefHarness
{

    public function test()
    {
        $this->def = new HTMLPurifier_AttrDef_URI_Host();

        $this->assertDef('[2001:DB8:0:0:8:800:200C:417A]'); // IPv6
        $this->assertDef('124.15.6.89'); // IPv4
        $this->assertDef('www.google.com'); // reg-name

        // more domain name tests
        $this->assertDef('test.');
        $this->assertDef('sub.test.');
        $this->assertDef('.test', false);
        $this->assertDef('ff');
        $this->assertDef('1f'); // per RFC 1123
        // See also http://serverfault.com/questions/638260/is-it-valid-for-a-hostname-to-start-with-a-digit
        $this->assertDef('-f', false);
        $this->assertDef('f1');
        $this->assertDef('f-', false);
        $this->assertDef('sub.ff');
        $this->assertDef('sub.1f'); // per RFC 1123
        $this->assertDef('sub.-f', false);
        $this->assertDef('sub.f1');
        $this->assertDef('sub.f-', false);
        $this->assertDef('ff.top');
        $this->assertDef('1f.top');
        $this->assertDef('-f.top', false);
        $this->assertDef('ff.top');
        $this->assertDef('f1.top');
        $this->assertDef('f1_f2.ex.top', false);
        $this->assertDef('f-.top', false);
        $this->assertDef('1a');

        // all-numeric top labels are forbidden by RFC 3696 (and invalid IPv4 must not fall through)
        $this->assertDef('123', false);
        $this->assertDef('123.', false);
        $this->assertDef('foo.123', false);
        $this->assertDef('foo.123.', false);
        $this->assertDef('127.1', false);
        $this->assertDef('2130706433', false);
        $this->assertDef('300.300.300.300', false);
        $this->assertDef('1.2.3.256', false);
        $this->assertDef('127.0.0.1.', false);
        $this->assertDef('foo.1-2');

        $this->assertDef("\xE4\xB8\xAD\xE6\x96\x87.com.cn", 'xn--fiq228c.com.cn', true);

    }

    public function testIDNA()
    {
        if (!$GLOBALS['HTMLPurifierTest']['Net_IDNA2'] && !function_exists("idn_to_ascii")) {
            return false;
        }
        $this->config->set('Core.EnableIDNA', true);
        $this->assertDef("\xE4\xB8\xAD\xE6\x96\x87.com.cn", "xn--fiq228c.com.cn");
        $this->assertDef("faß.de", "xn--fa-hia.de");
        $this->assertDef("faß.123", false); // all-numeric top label after IDNA
        $this->assertDef("foo.\xEF\xBC\x91\xEF\xBC\x92\xEF\xBC\x93", false); // fullwidth digits normalize to numeric TLD
        $this->assertDef("example.\xD1\x80\xD1\x84", "example.xn--p1ai");
        $this->assertDef("\xe2\x80\x85.com", false); // rejected
    }

    function testAllowUnderscore() {
        $this->config->set('Core.AllowHostnameUnderscore', true);
        $this->assertDef("foo_bar.example.com");
        $this->assertDef("foo_.example.com");
        $this->assertDef("_dmarc.example.com");
    }

}

// vim: et sw=4 sts=4
