<?php

declare(strict_types=1);

/*
 * AdvancedBilling
 *
 * This file was automatically generated for Maxio by APIMATIC v3.0 ( https://www.apimatic.io ).
 */

namespace AdvancedBillingLib\Models;

use AdvancedBillingLib\ApiHelper;
use AdvancedBillingLib\Utils\DateTimeHelper;
use stdClass;

class Customer implements \JsonSerializable
{
    /**
     * @var string|null
     */
    private $firstName;

    /**
     * @var string|null
     */
    private $lastName;

    /**
     * @var string|null
     */
    private $email;

    /**
     * @var array
     */
    private $ccEmails = [];

    /**
     * @var array
     */
    private $organization = [];

    /**
     * @var array
     */
    private $reference = [];

    /**
     * @var int|null
     */
    private $id;

    /**
     * @var \DateTime|null
     */
    private $createdAt;

    /**
     * @var \DateTime|null
     */
    private $updatedAt;

    /**
     * @var array
     */
    private $address = [];

    /**
     * @var array
     */
    private $address2 = [];

    /**
     * @var array
     */
    private $city = [];

    /**
     * @var array
     */
    private $state = [];

    /**
     * @var array
     */
    private $stateName = [];

    /**
     * @var array
     */
    private $zip = [];

    /**
     * @var array
     */
    private $country = [];

    /**
     * @var array
     */
    private $countryName = [];

    /**
     * @var array
     */
    private $phone = [];

    /**
     * @var array
     */
    private $verified = [];

    /**
     * @var array
     */
    private $portalCustomerCreatedAt = [];

    /**
     * @var array
     */
    private $portalInviteLastSentAt = [];

    /**
     * @var array
     */
    private $portalInviteLastAcceptedAt = [];

    /**
     * @var bool|null
     */
    private $taxExempt;

    /**
     * @var bool|null
     */
    private $surcharging;

    /**
     * @var array
     */
    private $vatNumber = [];

    /**
     * @var array
     */
    private $vatCountry = [];

    /**
     * @var array
     */
    private $entityIdentifierKind = [];

    /**
     * @var array
     */
    private $entityIdentifierValue = [];

    /**
     * @var array
     */
    private $parentId = [];

    /**
     * @var array
     */
    private $locale = [];

    /**
     * @var array
     */
    private $defaultSubscriptionGroupUid = [];

    /**
     * @var array
     */
    private $salesforceId = [];

    /**
     * @var array
     */
    private $taxExemptReason = [];

    /**
     * @var array
     */
    private $defaultAutoRenewalProfileId = [];

    /**
     * @var array
     */
    private $maxioid = [];

    /**
     * @var array
     */
    private $brandingThemeId = [];

    /**
     * @var array
     */
    private $electronicAddressKind = [];

    /**
     * @var array
     */
    private $electronicAddressValue = [];

    /**
     * @var array
     */
    private $autopayEnrollment = [];

    /**
     * Returns First Name.
     * The first name of the customer
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    /**
     * Sets First Name.
     * The first name of the customer
     *
     * @maps first_name
     */
    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    /**
     * Returns Last Name.
     * The last name of the customer
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    /**
     * Sets Last Name.
     * The last name of the customer
     *
     * @maps last_name
     */
    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    /**
     * Returns Email.
     * The email address of the customer
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Sets Email.
     * The email address of the customer
     *
     * @maps email
     */
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * Returns Cc Emails.
     * “A comma-separated list of emails that should be cc’d on all customer communications (e.g.,
     * “joe@example.com, sue@example.com”)”
     */
    public function getCcEmails(): ?string
    {
        if (count($this->ccEmails) == 0) {
            return null;
        }
        return $this->ccEmails['value'];
    }

    /**
     * Sets Cc Emails.
     * “A comma-separated list of emails that should be cc’d on all customer communications (e.g.,
     * “joe@example.com, sue@example.com”)”
     *
     * @maps cc_emails
     */
    public function setCcEmails(?string $ccEmails): void
    {
        $this->ccEmails['value'] = $ccEmails;
    }

    /**
     * Unsets Cc Emails.
     * “A comma-separated list of emails that should be cc’d on all customer communications (e.g.,
     * “joe@example.com, sue@example.com”)”
     */
    public function unsetCcEmails(): void
    {
        $this->ccEmails = [];
    }

    /**
     * Returns Organization.
     * The organization of the customer. If no value, `null` or empty string is provided, `organization`
     * will be populated with the customer's first and last name, separated with a space.
     */
    public function getOrganization(): ?string
    {
        if (count($this->organization) == 0) {
            return null;
        }
        return $this->organization['value'];
    }

    /**
     * Sets Organization.
     * The organization of the customer. If no value, `null` or empty string is provided, `organization`
     * will be populated with the customer's first and last name, separated with a space.
     *
     * @maps organization
     */
    public function setOrganization(?string $organization): void
    {
        $this->organization['value'] = $organization;
    }

    /**
     * Unsets Organization.
     * The organization of the customer. If no value, `null` or empty string is provided, `organization`
     * will be populated with the customer's first and last name, separated with a space.
     */
    public function unsetOrganization(): void
    {
        $this->organization = [];
    }

    /**
     * Returns Reference.
     * The unique identifier used within your own application for this customer
     */
    public function getReference(): ?string
    {
        if (count($this->reference) == 0) {
            return null;
        }
        return $this->reference['value'];
    }

    /**
     * Sets Reference.
     * The unique identifier used within your own application for this customer
     *
     * @maps reference
     */
    public function setReference(?string $reference): void
    {
        $this->reference['value'] = $reference;
    }

    /**
     * Unsets Reference.
     * The unique identifier used within your own application for this customer
     */
    public function unsetReference(): void
    {
        $this->reference = [];
    }

    /**
     * Returns Id.
     * The customer ID in Chargify
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Sets Id.
     * The customer ID in Chargify
     *
     * @maps id
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /**
     * Returns Created At.
     * The timestamp in which the customer object was created in Chargify
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    /**
     * Sets Created At.
     * The timestamp in which the customer object was created in Chargify
     *
     * @maps created_at
     * @factory \AdvancedBillingLib\Utils\DateTimeHelper::fromRfc3339DateTime
     */
    public function setCreatedAt(?\DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * Returns Updated At.
     * The timestamp in which the customer object was last edited
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    /**
     * Sets Updated At.
     * The timestamp in which the customer object was last edited
     *
     * @maps updated_at
     * @factory \AdvancedBillingLib\Utils\DateTimeHelper::fromRfc3339DateTime
     */
    public function setUpdatedAt(?\DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    /**
     * Returns Address.
     * The customer’s shipping street address (e.g., “123 Main St.”)
     */
    public function getAddress(): ?string
    {
        if (count($this->address) == 0) {
            return null;
        }
        return $this->address['value'];
    }

    /**
     * Sets Address.
     * The customer’s shipping street address (e.g., “123 Main St.”)
     *
     * @maps address
     */
    public function setAddress(?string $address): void
    {
        $this->address['value'] = $address;
    }

    /**
     * Unsets Address.
     * The customer’s shipping street address (e.g., “123 Main St.”)
     */
    public function unsetAddress(): void
    {
        $this->address = [];
    }

    /**
     * Returns Address 2.
     * Second line of the customer’s shipping address e.g., “Apt. 100”
     */
    public function getAddress2(): ?string
    {
        if (count($this->address2) == 0) {
            return null;
        }
        return $this->address2['value'];
    }

    /**
     * Sets Address 2.
     * Second line of the customer’s shipping address e.g., “Apt. 100”
     *
     * @maps address_2
     */
    public function setAddress2(?string $address2): void
    {
        $this->address2['value'] = $address2;
    }

    /**
     * Unsets Address 2.
     * Second line of the customer’s shipping address e.g., “Apt. 100”
     */
    public function unsetAddress2(): void
    {
        $this->address2 = [];
    }

    /**
     * Returns City.
     * The customer’s shipping address city (e.g., “Boston”)
     */
    public function getCity(): ?string
    {
        if (count($this->city) == 0) {
            return null;
        }
        return $this->city['value'];
    }

    /**
     * Sets City.
     * The customer’s shipping address city (e.g., “Boston”)
     *
     * @maps city
     */
    public function setCity(?string $city): void
    {
        $this->city['value'] = $city;
    }

    /**
     * Unsets City.
     * The customer’s shipping address city (e.g., “Boston”)
     */
    public function unsetCity(): void
    {
        $this->city = [];
    }

    /**
     * Returns State.
     * The customer’s shipping address state (e.g., “MA”)
     */
    public function getState(): ?string
    {
        if (count($this->state) == 0) {
            return null;
        }
        return $this->state['value'];
    }

    /**
     * Sets State.
     * The customer’s shipping address state (e.g., “MA”)
     *
     * @maps state
     */
    public function setState(?string $state): void
    {
        $this->state['value'] = $state;
    }

    /**
     * Unsets State.
     * The customer’s shipping address state (e.g., “MA”)
     */
    public function unsetState(): void
    {
        $this->state = [];
    }

    /**
     * Returns State Name.
     * The customer's full name of state
     */
    public function getStateName(): ?string
    {
        if (count($this->stateName) == 0) {
            return null;
        }
        return $this->stateName['value'];
    }

    /**
     * Sets State Name.
     * The customer's full name of state
     *
     * @maps state_name
     */
    public function setStateName(?string $stateName): void
    {
        $this->stateName['value'] = $stateName;
    }

    /**
     * Unsets State Name.
     * The customer's full name of state
     */
    public function unsetStateName(): void
    {
        $this->stateName = [];
    }

    /**
     * Returns Zip.
     * The customer’s shipping address zip code (e.g., “12345”)
     */
    public function getZip(): ?string
    {
        if (count($this->zip) == 0) {
            return null;
        }
        return $this->zip['value'];
    }

    /**
     * Sets Zip.
     * The customer’s shipping address zip code (e.g., “12345”)
     *
     * @maps zip
     */
    public function setZip(?string $zip): void
    {
        $this->zip['value'] = $zip;
    }

    /**
     * Unsets Zip.
     * The customer’s shipping address zip code (e.g., “12345”)
     */
    public function unsetZip(): void
    {
        $this->zip = [];
    }

    /**
     * Returns Country.
     * The customer shipping address country
     */
    public function getCountry(): ?string
    {
        if (count($this->country) == 0) {
            return null;
        }
        return $this->country['value'];
    }

    /**
     * Sets Country.
     * The customer shipping address country
     *
     * @maps country
     */
    public function setCountry(?string $country): void
    {
        $this->country['value'] = $country;
    }

    /**
     * Unsets Country.
     * The customer shipping address country
     */
    public function unsetCountry(): void
    {
        $this->country = [];
    }

    /**
     * Returns Country Name.
     * The customer's full name of country
     */
    public function getCountryName(): ?string
    {
        if (count($this->countryName) == 0) {
            return null;
        }
        return $this->countryName['value'];
    }

    /**
     * Sets Country Name.
     * The customer's full name of country
     *
     * @maps country_name
     */
    public function setCountryName(?string $countryName): void
    {
        $this->countryName['value'] = $countryName;
    }

    /**
     * Unsets Country Name.
     * The customer's full name of country
     */
    public function unsetCountryName(): void
    {
        $this->countryName = [];
    }

    /**
     * Returns Phone.
     * The phone number of the customer
     */
    public function getPhone(): ?string
    {
        if (count($this->phone) == 0) {
            return null;
        }
        return $this->phone['value'];
    }

    /**
     * Sets Phone.
     * The phone number of the customer
     *
     * @maps phone
     */
    public function setPhone(?string $phone): void
    {
        $this->phone['value'] = $phone;
    }

    /**
     * Unsets Phone.
     * The phone number of the customer
     */
    public function unsetPhone(): void
    {
        $this->phone = [];
    }

    /**
     * Returns Verified.
     * Is the customer verified to use ACH as a payment method.
     */
    public function getVerified(): ?bool
    {
        if (count($this->verified) == 0) {
            return null;
        }
        return $this->verified['value'];
    }

    /**
     * Sets Verified.
     * Is the customer verified to use ACH as a payment method.
     *
     * @maps verified
     */
    public function setVerified(?bool $verified): void
    {
        $this->verified['value'] = $verified;
    }

    /**
     * Unsets Verified.
     * Is the customer verified to use ACH as a payment method.
     */
    public function unsetVerified(): void
    {
        $this->verified = [];
    }

    /**
     * Returns Portal Customer Created At.
     * The timestamp of when the Billing Portal entry was created at for the customer
     */
    public function getPortalCustomerCreatedAt(): ?\DateTime
    {
        if (count($this->portalCustomerCreatedAt) == 0) {
            return null;
        }
        return $this->portalCustomerCreatedAt['value'];
    }

    /**
     * Sets Portal Customer Created At.
     * The timestamp of when the Billing Portal entry was created at for the customer
     *
     * @maps portal_customer_created_at
     * @factory \AdvancedBillingLib\Utils\DateTimeHelper::fromRfc3339DateTime
     */
    public function setPortalCustomerCreatedAt(?\DateTime $portalCustomerCreatedAt): void
    {
        $this->portalCustomerCreatedAt['value'] = $portalCustomerCreatedAt;
    }

    /**
     * Unsets Portal Customer Created At.
     * The timestamp of when the Billing Portal entry was created at for the customer
     */
    public function unsetPortalCustomerCreatedAt(): void
    {
        $this->portalCustomerCreatedAt = [];
    }

    /**
     * Returns Portal Invite Last Sent At.
     * The timestamp of when the Billing Portal invite was last sent at
     */
    public function getPortalInviteLastSentAt(): ?\DateTime
    {
        if (count($this->portalInviteLastSentAt) == 0) {
            return null;
        }
        return $this->portalInviteLastSentAt['value'];
    }

    /**
     * Sets Portal Invite Last Sent At.
     * The timestamp of when the Billing Portal invite was last sent at
     *
     * @maps portal_invite_last_sent_at
     * @factory \AdvancedBillingLib\Utils\DateTimeHelper::fromRfc3339DateTime
     */
    public function setPortalInviteLastSentAt(?\DateTime $portalInviteLastSentAt): void
    {
        $this->portalInviteLastSentAt['value'] = $portalInviteLastSentAt;
    }

    /**
     * Unsets Portal Invite Last Sent At.
     * The timestamp of when the Billing Portal invite was last sent at
     */
    public function unsetPortalInviteLastSentAt(): void
    {
        $this->portalInviteLastSentAt = [];
    }

    /**
     * Returns Portal Invite Last Accepted At.
     * The timestamp of when the Billing Portal invite was last accepted
     */
    public function getPortalInviteLastAcceptedAt(): ?\DateTime
    {
        if (count($this->portalInviteLastAcceptedAt) == 0) {
            return null;
        }
        return $this->portalInviteLastAcceptedAt['value'];
    }

    /**
     * Sets Portal Invite Last Accepted At.
     * The timestamp of when the Billing Portal invite was last accepted
     *
     * @maps portal_invite_last_accepted_at
     * @factory \AdvancedBillingLib\Utils\DateTimeHelper::fromRfc3339DateTime
     */
    public function setPortalInviteLastAcceptedAt(?\DateTime $portalInviteLastAcceptedAt): void
    {
        $this->portalInviteLastAcceptedAt['value'] = $portalInviteLastAcceptedAt;
    }

    /**
     * Unsets Portal Invite Last Accepted At.
     * The timestamp of when the Billing Portal invite was last accepted
     */
    public function unsetPortalInviteLastAcceptedAt(): void
    {
        $this->portalInviteLastAcceptedAt = [];
    }

    /**
     * Returns Tax Exempt.
     * The tax exempt status for the customer. Acceptable values are true or 1 for true and false or 0 for
     * false.
     */
    public function getTaxExempt(): ?bool
    {
        return $this->taxExempt;
    }

    /**
     * Sets Tax Exempt.
     * The tax exempt status for the customer. Acceptable values are true or 1 for true and false or 0 for
     * false.
     *
     * @maps tax_exempt
     */
    public function setTaxExempt(?bool $taxExempt): void
    {
        $this->taxExempt = $taxExempt;
    }

    /**
     * Returns Surcharging.
     * Whether surcharging is enabled for the customer. Only included on sites where surcharging control is
     * enabled.
     */
    public function getSurcharging(): ?bool
    {
        return $this->surcharging;
    }

    /**
     * Sets Surcharging.
     * Whether surcharging is enabled for the customer. Only included on sites where surcharging control is
     * enabled.
     *
     * @maps surcharging
     */
    public function setSurcharging(?bool $surcharging): void
    {
        $this->surcharging = $surcharging;
    }

    /**
     * Returns Vat Number.
     * The VAT business identification number for the customer. This number is used to determine VAT tax
     * opt out rules. It is not validated when added or updated on a customer record. Instead, it is
     * validated via VIES before calculating taxes. Only valid business identification numbers will allow
     * for VAT opt out. When the customer holds an entity identifier, this field returns that identifier's
     * value, whatever its kind.
     */
    public function getVatNumber(): ?string
    {
        if (count($this->vatNumber) == 0) {
            return null;
        }
        return $this->vatNumber['value'];
    }

    /**
     * Sets Vat Number.
     * The VAT business identification number for the customer. This number is used to determine VAT tax
     * opt out rules. It is not validated when added or updated on a customer record. Instead, it is
     * validated via VIES before calculating taxes. Only valid business identification numbers will allow
     * for VAT opt out. When the customer holds an entity identifier, this field returns that identifier's
     * value, whatever its kind.
     *
     * @maps vat_number
     */
    public function setVatNumber(?string $vatNumber): void
    {
        $this->vatNumber['value'] = $vatNumber;
    }

    /**
     * Unsets Vat Number.
     * The VAT business identification number for the customer. This number is used to determine VAT tax
     * opt out rules. It is not validated when added or updated on a customer record. Instead, it is
     * validated via VIES before calculating taxes. Only valid business identification numbers will allow
     * for VAT opt out. When the customer holds an entity identifier, this field returns that identifier's
     * value, whatever its kind.
     */
    public function unsetVatNumber(): void
    {
        $this->vatNumber = [];
    }

    /**
     * Returns Vat Country.
     * The two-letter ISO 3166-1 country code that qualifies the customer's VAT number. Set to `null` when
     * an identifier is stored through `entity_identifier_kind` for a kind that is not tied to a VAT
     * country, meaning `company_reg`, `gln`, `duns`, or `lei`.
     */
    public function getVatCountry(): ?string
    {
        if (count($this->vatCountry) == 0) {
            return null;
        }
        return $this->vatCountry['value'];
    }

    /**
     * Sets Vat Country.
     * The two-letter ISO 3166-1 country code that qualifies the customer's VAT number. Set to `null` when
     * an identifier is stored through `entity_identifier_kind` for a kind that is not tied to a VAT
     * country, meaning `company_reg`, `gln`, `duns`, or `lei`.
     *
     * @maps vat_country
     */
    public function setVatCountry(?string $vatCountry): void
    {
        $this->vatCountry['value'] = $vatCountry;
    }

    /**
     * Unsets Vat Country.
     * The two-letter ISO 3166-1 country code that qualifies the customer's VAT number. Set to `null` when
     * an identifier is stored through `entity_identifier_kind` for a kind that is not tied to a VAT
     * country, meaning `company_reg`, `gln`, `duns`, or `lei`.
     */
    public function unsetVatCountry(): void
    {
        $this->vatCountry = [];
    }

    /**
     * Returns Entity Identifier Kind.
     * The kind of tax or business identifier held by the customer. Returned as `null` when the customer
     * has no entity identifier, including a legacy customer whose `vat_number` predates entity identifiers.
     */
    public function getEntityIdentifierKind(): ?string
    {
        if (count($this->entityIdentifierKind) == 0) {
            return null;
        }
        return $this->entityIdentifierKind['value'];
    }

    /**
     * Sets Entity Identifier Kind.
     * The kind of tax or business identifier held by the customer. Returned as `null` when the customer
     * has no entity identifier, including a legacy customer whose `vat_number` predates entity identifiers.
     *
     * @maps entity_identifier_kind
     * @factory \AdvancedBillingLib\Models\EntityIdentifierKind::checkValue
     */
    public function setEntityIdentifierKind(?string $entityIdentifierKind): void
    {
        $this->entityIdentifierKind['value'] = $entityIdentifierKind;
    }

    /**
     * Unsets Entity Identifier Kind.
     * The kind of tax or business identifier held by the customer. Returned as `null` when the customer
     * has no entity identifier, including a legacy customer whose `vat_number` predates entity identifiers.
     */
    public function unsetEntityIdentifierKind(): void
    {
        $this->entityIdentifierKind = [];
    }

    /**
     * Returns Entity Identifier Value.
     * The value of the customer's tax or business identifier. Returned as `null` when the customer has no
     * entity identifier.
     */
    public function getEntityIdentifierValue(): ?string
    {
        if (count($this->entityIdentifierValue) == 0) {
            return null;
        }
        return $this->entityIdentifierValue['value'];
    }

    /**
     * Sets Entity Identifier Value.
     * The value of the customer's tax or business identifier. Returned as `null` when the customer has no
     * entity identifier.
     *
     * @maps entity_identifier_value
     */
    public function setEntityIdentifierValue(?string $entityIdentifierValue): void
    {
        $this->entityIdentifierValue['value'] = $entityIdentifierValue;
    }

    /**
     * Unsets Entity Identifier Value.
     * The value of the customer's tax or business identifier. Returned as `null` when the customer has no
     * entity identifier.
     */
    public function unsetEntityIdentifierValue(): void
    {
        $this->entityIdentifierValue = [];
    }

    /**
     * Returns Parent Id.
     * The parent ID in Chargify if applicable. Parent is another Customer object.
     */
    public function getParentId(): ?int
    {
        if (count($this->parentId) == 0) {
            return null;
        }
        return $this->parentId['value'];
    }

    /**
     * Sets Parent Id.
     * The parent ID in Chargify if applicable. Parent is another Customer object.
     *
     * @maps parent_id
     */
    public function setParentId(?int $parentId): void
    {
        $this->parentId['value'] = $parentId;
    }

    /**
     * Unsets Parent Id.
     * The parent ID in Chargify if applicable. Parent is another Customer object.
     */
    public function unsetParentId(): void
    {
        $this->parentId = [];
    }

    /**
     * Returns Locale.
     * The locale for the customer to identify language-region
     */
    public function getLocale(): ?string
    {
        if (count($this->locale) == 0) {
            return null;
        }
        return $this->locale['value'];
    }

    /**
     * Sets Locale.
     * The locale for the customer to identify language-region
     *
     * @maps locale
     */
    public function setLocale(?string $locale): void
    {
        $this->locale['value'] = $locale;
    }

    /**
     * Unsets Locale.
     * The locale for the customer to identify language-region
     */
    public function unsetLocale(): void
    {
        $this->locale = [];
    }

    /**
     * Returns Default Subscription Group Uid.
     */
    public function getDefaultSubscriptionGroupUid(): ?string
    {
        if (count($this->defaultSubscriptionGroupUid) == 0) {
            return null;
        }
        return $this->defaultSubscriptionGroupUid['value'];
    }

    /**
     * Sets Default Subscription Group Uid.
     *
     * @maps default_subscription_group_uid
     */
    public function setDefaultSubscriptionGroupUid(?string $defaultSubscriptionGroupUid): void
    {
        $this->defaultSubscriptionGroupUid['value'] = $defaultSubscriptionGroupUid;
    }

    /**
     * Unsets Default Subscription Group Uid.
     */
    public function unsetDefaultSubscriptionGroupUid(): void
    {
        $this->defaultSubscriptionGroupUid = [];
    }

    /**
     * Returns Salesforce Id.
     * The Salesforce ID for the customer
     */
    public function getSalesforceId(): ?string
    {
        if (count($this->salesforceId) == 0) {
            return null;
        }
        return $this->salesforceId['value'];
    }

    /**
     * Sets Salesforce Id.
     * The Salesforce ID for the customer
     *
     * @maps salesforce_id
     */
    public function setSalesforceId(?string $salesforceId): void
    {
        $this->salesforceId['value'] = $salesforceId;
    }

    /**
     * Unsets Salesforce Id.
     * The Salesforce ID for the customer
     */
    public function unsetSalesforceId(): void
    {
        $this->salesforceId = [];
    }

    /**
     * Returns Tax Exempt Reason.
     * The Tax Exemption Reason Code for the customer
     */
    public function getTaxExemptReason(): ?string
    {
        if (count($this->taxExemptReason) == 0) {
            return null;
        }
        return $this->taxExemptReason['value'];
    }

    /**
     * Sets Tax Exempt Reason.
     * The Tax Exemption Reason Code for the customer
     *
     * @maps tax_exempt_reason
     */
    public function setTaxExemptReason(?string $taxExemptReason): void
    {
        $this->taxExemptReason['value'] = $taxExemptReason;
    }

    /**
     * Unsets Tax Exempt Reason.
     * The Tax Exemption Reason Code for the customer
     */
    public function unsetTaxExemptReason(): void
    {
        $this->taxExemptReason = [];
    }

    /**
     * Returns Default Auto Renewal Profile Id.
     * The default auto-renewal profile ID for the customer
     */
    public function getDefaultAutoRenewalProfileId(): ?int
    {
        if (count($this->defaultAutoRenewalProfileId) == 0) {
            return null;
        }
        return $this->defaultAutoRenewalProfileId['value'];
    }

    /**
     * Sets Default Auto Renewal Profile Id.
     * The default auto-renewal profile ID for the customer
     *
     * @maps default_auto_renewal_profile_id
     */
    public function setDefaultAutoRenewalProfileId(?int $defaultAutoRenewalProfileId): void
    {
        $this->defaultAutoRenewalProfileId['value'] = $defaultAutoRenewalProfileId;
    }

    /**
     * Unsets Default Auto Renewal Profile Id.
     * The default auto-renewal profile ID for the customer
     */
    public function unsetDefaultAutoRenewalProfileId(): void
    {
        $this->defaultAutoRenewalProfileId = [];
    }

    /**
     * Returns Maxioid.
     * The Maxio-generated unique identifier for the customer.
     */
    public function getMaxioid(): ?string
    {
        if (count($this->maxioid) == 0) {
            return null;
        }
        return $this->maxioid['value'];
    }

    /**
     * Sets Maxioid.
     * The Maxio-generated unique identifier for the customer.
     *
     * @maps maxioid
     */
    public function setMaxioid(?string $maxioid): void
    {
        $this->maxioid['value'] = $maxioid;
    }

    /**
     * Unsets Maxioid.
     * The Maxio-generated unique identifier for the customer.
     */
    public function unsetMaxioid(): void
    {
        $this->maxioid = [];
    }

    /**
     * Returns Branding Theme Id.
     * The ID of the Branding Theme assigned to this customer as the customer's default Branding Theme.
     * This customer-level Branding Theme is used when a subscription does not have its own subscription-
     * level Branding Theme.  Available only when Branding Themes are enabled for the site.
     */
    public function getBrandingThemeId(): ?int
    {
        if (count($this->brandingThemeId) == 0) {
            return null;
        }
        return $this->brandingThemeId['value'];
    }

    /**
     * Sets Branding Theme Id.
     * The ID of the Branding Theme assigned to this customer as the customer's default Branding Theme.
     * This customer-level Branding Theme is used when a subscription does not have its own subscription-
     * level Branding Theme.  Available only when Branding Themes are enabled for the site.
     *
     * @maps branding_theme_id
     */
    public function setBrandingThemeId(?int $brandingThemeId): void
    {
        $this->brandingThemeId['value'] = $brandingThemeId;
    }

    /**
     * Unsets Branding Theme Id.
     * The ID of the Branding Theme assigned to this customer as the customer's default Branding Theme.
     * This customer-level Branding Theme is used when a subscription does not have its own subscription-
     * level Branding Theme.  Available only when Branding Themes are enabled for the site.
     */
    public function unsetBrandingThemeId(): void
    {
        $this->brandingThemeId = [];
    }

    /**
     * Returns Electronic Address Kind.
     * The kind of electronic address held by the customer, such as `ovt_fi` or `addressing_line_fr`.
     * Returned as `null` when the customer has no electronic address.
     */
    public function getElectronicAddressKind(): ?string
    {
        if (count($this->electronicAddressKind) == 0) {
            return null;
        }
        return $this->electronicAddressKind['value'];
    }

    /**
     * Sets Electronic Address Kind.
     * The kind of electronic address held by the customer, such as `ovt_fi` or `addressing_line_fr`.
     * Returned as `null` when the customer has no electronic address.
     *
     * @maps electronic_address_kind
     */
    public function setElectronicAddressKind(?string $electronicAddressKind): void
    {
        $this->electronicAddressKind['value'] = $electronicAddressKind;
    }

    /**
     * Unsets Electronic Address Kind.
     * The kind of electronic address held by the customer, such as `ovt_fi` or `addressing_line_fr`.
     * Returned as `null` when the customer has no electronic address.
     */
    public function unsetElectronicAddressKind(): void
    {
        $this->electronicAddressKind = [];
    }

    /**
     * Returns Electronic Address Value.
     * The customer's electronic address identifier value. Returned as `null` when the customer has no
     * electronic address.
     */
    public function getElectronicAddressValue(): ?string
    {
        if (count($this->electronicAddressValue) == 0) {
            return null;
        }
        return $this->electronicAddressValue['value'];
    }

    /**
     * Sets Electronic Address Value.
     * The customer's electronic address identifier value. Returned as `null` when the customer has no
     * electronic address.
     *
     * @maps electronic_address_value
     */
    public function setElectronicAddressValue(?string $electronicAddressValue): void
    {
        $this->electronicAddressValue['value'] = $electronicAddressValue;
    }

    /**
     * Unsets Electronic Address Value.
     * The customer's electronic address identifier value. Returned as `null` when the customer has no
     * electronic address.
     */
    public function unsetElectronicAddressValue(): void
    {
        $this->electronicAddressValue = [];
    }

    /**
     * Returns Autopay Enrollment.
     * The customer's autopay enrollment mode: `disabled`, `manual_enroll`, or `auto_enroll`. Returned as
     * `null` when no mode is set. This field is omitted on sites without invoice-centric billing.
     */
    public function getAutopayEnrollment(): ?string
    {
        if (count($this->autopayEnrollment) == 0) {
            return null;
        }
        return $this->autopayEnrollment['value'];
    }

    /**
     * Sets Autopay Enrollment.
     * The customer's autopay enrollment mode: `disabled`, `manual_enroll`, or `auto_enroll`. Returned as
     * `null` when no mode is set. This field is omitted on sites without invoice-centric billing.
     *
     * @maps autopay_enrollment
     */
    public function setAutopayEnrollment(?string $autopayEnrollment): void
    {
        $this->autopayEnrollment['value'] = $autopayEnrollment;
    }

    /**
     * Unsets Autopay Enrollment.
     * The customer's autopay enrollment mode: `disabled`, `manual_enroll`, or `auto_enroll`. Returned as
     * `null` when no mode is set. This field is omitted on sites without invoice-centric billing.
     */
    public function unsetAutopayEnrollment(): void
    {
        $this->autopayEnrollment = [];
    }

    /**
     * Converts the Customer object to a human-readable string representation.
     *
     * @return string The string representation of the Customer object.
     */
    public function __toString(): string
    {
        return ApiHelper::stringify(
            'Customer',
            [
                'firstName' => $this->firstName,
                'lastName' => $this->lastName,
                'email' => $this->email,
                'ccEmails' => $this->getCcEmails(),
                'organization' => $this->getOrganization(),
                'reference' => $this->getReference(),
                'id' => $this->id,
                'createdAt' => $this->createdAt,
                'updatedAt' => $this->updatedAt,
                'address' => $this->getAddress(),
                'address2' => $this->getAddress2(),
                'city' => $this->getCity(),
                'state' => $this->getState(),
                'stateName' => $this->getStateName(),
                'zip' => $this->getZip(),
                'country' => $this->getCountry(),
                'countryName' => $this->getCountryName(),
                'phone' => $this->getPhone(),
                'verified' => $this->getVerified(),
                'portalCustomerCreatedAt' => $this->getPortalCustomerCreatedAt(),
                'portalInviteLastSentAt' => $this->getPortalInviteLastSentAt(),
                'portalInviteLastAcceptedAt' => $this->getPortalInviteLastAcceptedAt(),
                'taxExempt' => $this->taxExempt,
                'surcharging' => $this->surcharging,
                'vatNumber' => $this->getVatNumber(),
                'vatCountry' => $this->getVatCountry(),
                'entityIdentifierKind' => $this->getEntityIdentifierKind(),
                'entityIdentifierValue' => $this->getEntityIdentifierValue(),
                'parentId' => $this->getParentId(),
                'locale' => $this->getLocale(),
                'defaultSubscriptionGroupUid' => $this->getDefaultSubscriptionGroupUid(),
                'salesforceId' => $this->getSalesforceId(),
                'taxExemptReason' => $this->getTaxExemptReason(),
                'defaultAutoRenewalProfileId' => $this->getDefaultAutoRenewalProfileId(),
                'maxioid' => $this->getMaxioid(),
                'brandingThemeId' => $this->getBrandingThemeId(),
                'electronicAddressKind' => $this->getElectronicAddressKind(),
                'electronicAddressValue' => $this->getElectronicAddressValue(),
                'autopayEnrollment' => $this->getAutopayEnrollment(),
                'additionalProperties' => $this->additionalProperties
            ]
        );
    }

    private $additionalProperties = [];

    /**
     * Add an additional property to this model.
     *
     * @param string $name Name of property.
     * @param mixed $value Value of property.
     */
    public function addAdditionalProperty(string $name, $value)
    {
        $this->additionalProperties[$name] = $value;
    }

    /**
     * Find an additional property by name in this model or false if property does not exist.
     *
     * @param string $name Name of property.
     *
     * @return mixed|false Value of the property.
     */
    public function findAdditionalProperty(string $name)
    {
        if (isset($this->additionalProperties[$name])) {
            return $this->additionalProperties[$name];
        }
        return false;
    }

    /**
     * Encode this object to JSON
     *
     * @param bool $asArrayWhenEmpty Whether to serialize this model as an array whenever no fields
     *        are set. (default: false)
     *
     * @return array|stdClass
     */
    #[\ReturnTypeWillChange] // @phan-suppress-current-line PhanUndeclaredClassAttribute for (php < 8.1)
    public function jsonSerialize(bool $asArrayWhenEmpty = false)
    {
        $json = [];
        if (isset($this->firstName)) {
            $json['first_name']                      = $this->firstName;
        }
        if (isset($this->lastName)) {
            $json['last_name']                       = $this->lastName;
        }
        if (isset($this->email)) {
            $json['email']                           = $this->email;
        }
        if (!empty($this->ccEmails)) {
            $json['cc_emails']                       = $this->ccEmails['value'];
        }
        if (!empty($this->organization)) {
            $json['organization']                    = $this->organization['value'];
        }
        if (!empty($this->reference)) {
            $json['reference']                       = $this->reference['value'];
        }
        if (isset($this->id)) {
            $json['id']                              = $this->id;
        }
        if (isset($this->createdAt)) {
            $json['created_at']                      = DateTimeHelper::toRfc3339DateTime($this->createdAt);
        }
        if (isset($this->updatedAt)) {
            $json['updated_at']                      = DateTimeHelper::toRfc3339DateTime($this->updatedAt);
        }
        if (!empty($this->address)) {
            $json['address']                         = $this->address['value'];
        }
        if (!empty($this->address2)) {
            $json['address_2']                       = $this->address2['value'];
        }
        if (!empty($this->city)) {
            $json['city']                            = $this->city['value'];
        }
        if (!empty($this->state)) {
            $json['state']                           = $this->state['value'];
        }
        if (!empty($this->stateName)) {
            $json['state_name']                      = $this->stateName['value'];
        }
        if (!empty($this->zip)) {
            $json['zip']                             = $this->zip['value'];
        }
        if (!empty($this->country)) {
            $json['country']                         = $this->country['value'];
        }
        if (!empty($this->countryName)) {
            $json['country_name']                    = $this->countryName['value'];
        }
        if (!empty($this->phone)) {
            $json['phone']                           = $this->phone['value'];
        }
        if (!empty($this->verified)) {
            $json['verified']                        = $this->verified['value'];
        }
        if (!empty($this->portalCustomerCreatedAt)) {
            $json['portal_customer_created_at']      =
                DateTimeHelper::toRfc3339DateTime(
                    $this->portalCustomerCreatedAt['value']
                );
        }
        if (!empty($this->portalInviteLastSentAt)) {
            $json['portal_invite_last_sent_at']      =
                DateTimeHelper::toRfc3339DateTime(
                    $this->portalInviteLastSentAt['value']
                );
        }
        if (!empty($this->portalInviteLastAcceptedAt)) {
            $json['portal_invite_last_accepted_at']  =
                DateTimeHelper::toRfc3339DateTime(
                    $this->portalInviteLastAcceptedAt['value']
                );
        }
        if (isset($this->taxExempt)) {
            $json['tax_exempt']                      = $this->taxExempt;
        }
        if (isset($this->surcharging)) {
            $json['surcharging']                     = $this->surcharging;
        }
        if (!empty($this->vatNumber)) {
            $json['vat_number']                      = $this->vatNumber['value'];
        }
        if (!empty($this->vatCountry)) {
            $json['vat_country']                     = $this->vatCountry['value'];
        }
        if (!empty($this->entityIdentifierKind)) {
            $json['entity_identifier_kind']          =
                EntityIdentifierKind::checkValue(
                    $this->entityIdentifierKind['value']
                );
        }
        if (!empty($this->entityIdentifierValue)) {
            $json['entity_identifier_value']         = $this->entityIdentifierValue['value'];
        }
        if (!empty($this->parentId)) {
            $json['parent_id']                       = $this->parentId['value'];
        }
        if (!empty($this->locale)) {
            $json['locale']                          = $this->locale['value'];
        }
        if (!empty($this->defaultSubscriptionGroupUid)) {
            $json['default_subscription_group_uid']  = $this->defaultSubscriptionGroupUid['value'];
        }
        if (!empty($this->salesforceId)) {
            $json['salesforce_id']                   = $this->salesforceId['value'];
        }
        if (!empty($this->taxExemptReason)) {
            $json['tax_exempt_reason']               = $this->taxExemptReason['value'];
        }
        if (!empty($this->defaultAutoRenewalProfileId)) {
            $json['default_auto_renewal_profile_id'] = $this->defaultAutoRenewalProfileId['value'];
        }
        if (!empty($this->maxioid)) {
            $json['maxioid']                         = $this->maxioid['value'];
        }
        if (!empty($this->brandingThemeId)) {
            $json['branding_theme_id']               = $this->brandingThemeId['value'];
        }
        if (!empty($this->electronicAddressKind)) {
            $json['electronic_address_kind']         = $this->electronicAddressKind['value'];
        }
        if (!empty($this->electronicAddressValue)) {
            $json['electronic_address_value']        = $this->electronicAddressValue['value'];
        }
        if (!empty($this->autopayEnrollment)) {
            $json['autopay_enrollment']              = $this->autopayEnrollment['value'];
        }
        $json = array_merge($json, $this->additionalProperties);

        return (!$asArrayWhenEmpty && empty($json)) ? new stdClass() : $json;
    }
}
