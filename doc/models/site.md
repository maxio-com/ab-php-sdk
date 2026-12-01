
# Site

## Structure

`Site`

## Fields

| Name | Type | Tags | Description | Getter | Setter |
|  --- | --- | --- | --- | --- | --- |
| `id` | `?int` | Optional | - | getId(): ?int | setId(?int id): void |
| `name` | `?string` | Optional | - | getName(): ?string | setName(?string name): void |
| `subdomain` | `?string` | Optional | - | getSubdomain(): ?string | setSubdomain(?string subdomain): void |
| `currency` | `?string` | Optional | - | getCurrency(): ?string | setCurrency(?string currency): void |
| `sellerId` | `?int` | Optional | - | getSellerId(): ?int | setSellerId(?int sellerId): void |
| `nonPrimaryCurrencies` | `?(string[])` | Optional | - | getNonPrimaryCurrencies(): ?array | setNonPrimaryCurrencies(?array nonPrimaryCurrencies): void |
| `relationshipInvoicingEnabled` | `?bool` | Optional | - | getRelationshipInvoicingEnabled(): ?bool | setRelationshipInvoicingEnabled(?bool relationshipInvoicingEnabled): void |
| `scheduleSubscriptionCancellationEnabled` | `?bool` | Optional | - | getScheduleSubscriptionCancellationEnabled(): ?bool | setScheduleSubscriptionCancellationEnabled(?bool scheduleSubscriptionCancellationEnabled): void |
| `customerHierarchyEnabled` | `?bool` | Optional | - | getCustomerHierarchyEnabled(): ?bool | setCustomerHierarchyEnabled(?bool customerHierarchyEnabled): void |
| `whopaysEnabled` | `?bool` | Optional | - | getWhopaysEnabled(): ?bool | setWhopaysEnabled(?bool whopaysEnabled): void |
| `whopaysDefaultPayer` | `?string` | Optional | - | getWhopaysDefaultPayer(): ?string | setWhopaysDefaultPayer(?string whopaysDefaultPayer): void |
| `allocationSettings` | [`?AllocationSettings`](../../doc/models/allocation-settings.md) | Optional | - | getAllocationSettings(): ?AllocationSettings | setAllocationSettings(?AllocationSettings allocationSettings): void |
| `defaultPaymentCollectionMethod` | `?string` | Optional | - | getDefaultPaymentCollectionMethod(): ?string | setDefaultPaymentCollectionMethod(?string defaultPaymentCollectionMethod): void |
| `organizationAddress` | [`?OrganizationAddress`](../../doc/models/organization-address.md) | Optional | - | getOrganizationAddress(): ?OrganizationAddress | setOrganizationAddress(?OrganizationAddress organizationAddress): void |
| `taxConfiguration` | [`?TaxConfiguration`](../../doc/models/tax-configuration.md) | Optional | - | getTaxConfiguration(): ?TaxConfiguration | setTaxConfiguration(?TaxConfiguration taxConfiguration): void |
| `netTerms` | [`?NetTerms`](../../doc/models/net-terms.md) | Optional | - | getNetTerms(): ?NetTerms | setNetTerms(?NetTerms netTerms): void |
| `multiFrequencyEnabled` | `?bool` | Optional | Whether the site has the multi-frequency billing feature enabled. Only present when relationship invoicing is active. | getMultiFrequencyEnabled(): ?bool | setMultiFrequencyEnabled(?bool multiFrequencyEnabled): void |
| `autoRenewalsEnabled` | `?bool` | Optional | Whether the auto-renewals feature is enabled for this site. | getAutoRenewalsEnabled(): ?bool | setAutoRenewalsEnabled(?bool autoRenewalsEnabled): void |
| `listPricingEnabled` | `?bool` | Optional | Indicates whether the site has list vs sales pricing enabled. | getListPricingEnabled(): ?bool | setListPricingEnabled(?bool listPricingEnabled): void |
| `planlessSubscriptionsEnabled` | `?bool` | Optional | Indicates whether the site allows subscriptions without a plan. | getPlanlessSubscriptionsEnabled(): ?bool | setPlanlessSubscriptionsEnabled(?bool planlessSubscriptionsEnabled): void |
| `portalEnabled` | `?bool` | Optional | Whether the Billing Portal is enabled for this site. | getPortalEnabled(): ?bool | setPortalEnabled(?bool portalEnabled): void |
| `test` | `?bool` | Optional | - | getTest(): ?bool | setTest(?bool test): void |
| `entitlementsEnabled` | `?bool` | Optional | Whether Entitlements is enabled for this site. | getEntitlementsEnabled(): ?bool | setEntitlementsEnabled(?bool entitlementsEnabled): void |
| `walletsEnabled` | `?bool` | Optional | Whether Wallets is enabled for this site. | getWalletsEnabled(): ?bool | setWalletsEnabled(?bool walletsEnabled): void |
| `acceptedPaymentTypes` | `?(string[])` | Optional | Payment types accepted by this site, such as `credit_card` or `bank_account`. The array is empty if no supported payment type is available. | getAcceptedPaymentTypes(): ?array | setAcceptedPaymentTypes(?array acceptedPaymentTypes): void |

## Example

```php
use AdvancedBillingLib\Models\Builders\SiteBuilder;

$site = SiteBuilder::init()
    ->id(64)
    ->name('name4')
    ->subdomain('subdomain0')
    ->currency('currency4')
    ->sellerId(228)
    ->build();
```

