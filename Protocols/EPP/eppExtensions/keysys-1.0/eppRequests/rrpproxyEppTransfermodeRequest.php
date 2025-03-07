<?php
namespace Metaregistrar\EPP;

/*
<extension>
     <keysys:update xmlns:keysys="http://www.key-systems.net/epp/keysys-1.0">
      <keysys:domain>
       <keysys:transfermode>DEFAULT</keysys:transfermode>
      </keysys:domain>
     </keysys:update>
   </extension>
 */


class rrpproxyEppTransfermodeRequest extends eppUpdateDomainRequest {

    const RRP_TRANSFERMODE_DEFAULT = "DEFAULT";
    const RRP_TRANSFERMODE_AUTOAPPROVE = "AUTOAPPROVE";
    const RRP_TRANSFERMODE_AUTODENY = "AUTODENY";

    /**
     * rrpproxyEppTransfermodeRequest constructor.
     *
     * @param eppDomain $domain
     * @param string $transfermode
     *
     * @throws eppException|\DOMException
     */
    function __construct(eppDomain $domain, $transfermode) {
        $upd = new eppDomain($domain->getDomainname());
        parent::__construct($domain, null, null, $upd);
        $this->addTransfermode($transfermode);
        parent::addSessionId();
    }

    /**
     * @param $transfermode
     *
     * @throws \DOMException
     */
    private function addTransfermode($transfermode){
        $ext = $this->createElement('extension');
        $infdata = $this->createElement('keysys:update');
        $domdata = $this->createElement('keysys:domain');
        $cd = $this->createElement('keysys:transfermode', $transfermode);
        $domdata->appendChild($cd);
        $infdata->appendChild($domdata);
        $ext->appendChild($infdata);
        $this->getCommand()->appendChild($ext);
    }
}