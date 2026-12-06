<?php

class HTMLPurifier_URIFilter_HostBlacklistTest extends HTMLPurifier_URIFilterHarness
{

    public function setUp()
    {
        parent::setUp();
        $this->filter = new HTMLPurifier_URIFilter_HostBlacklist();
    }

    public function testRejectBlacklistedHost()
    {
        $this->config->set('URI.HostBlacklist', 'example.com');
        $this->assertFiltering('http://example.com', false);
    }

    public function testRejectBlacklistedHostThoughNotTrue()
    {
        // maybe this behavior should change
        $this->config->set('URI.HostBlacklist', 'example.com');
        $this->assertFiltering('http://example.comcast.com', false);
    }

    public function testRejectBlacklistedHostMixedCase()
    {
        $this->config->set('URI.HostBlacklist', 'example.com');
        $this->assertFiltering('http://EXAMPLE.COM', false);
        $this->assertFiltering('http://eXaMpLe.CoM', false);
        $this->assertFiltering('http://SUB.EXAMPLE.COM', false);
    }

    public function testRejectBlacklistedHostMixedCaseBlacklist()
    {
        $this->config->set('URI.HostBlacklist', 'EXAMPLE.COM');
        $this->assertFiltering('http://example.com', false);
    }

    public function testPreserveNonBlacklistedHostMixedCase()
    {
        $this->config->set('URI.HostBlacklist', 'example.com');
        $this->assertFiltering('http://GOOGLE.COM');
    }

    public function testPreserveNonBlacklistedHost()
    {
        $this->config->set('URI.HostBlacklist', 'example.com');
        $this->assertFiltering('http://google.com');
    }

    public function testFragment()
    {
        $this->config->set('URI.HostBlacklist', 'example.com');
        $this->assertFiltering('#foo');
    }

}

// vim: et sw=4 sts=4
