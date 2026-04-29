import {StrictMode} from 'react';
import {createRoot} from 'react-dom/client';
import {MailingPage} from './Pages/Mailing/MailingPage.jsx';
import {MailingCreatePage} from './Pages/Mailing/MailingCreatePage.jsx';
import {BotIndexPage} from './Pages/Bot/Index/BotIndexPage.jsx';
import {BotStepIndexPage} from "./Pages/BotStep/BotStepIndexPage.jsx";
import {MailingReportPage} from "./Pages/ReportMailing/MailingReportPage.jsx";
import {IntegrationIndexPage} from "./Pages/Integrations/IntegrationIndexPage.jsx";
import {FacebookIndexPage} from "./Pages/Integrations/facebook/FacebookIndexPage.jsx";
import {GtcIndexPage} from "./Pages/Integrations/gtc/GtcIndexPage.jsx";
import {ReferralPage} from "./Pages/Referral/Index/ReferraPage.jsx";
import {ReferralLevelIndexPage} from "./Pages/Referral/Levels/ReferralLevelIndexPage.jsx";
import {BotReferralLevelPage} from "./Pages/Referral/LevelSystem/BotReferralLevelPage.jsx";
import {BotReferralActionPage} from "./Pages/Referral/ActionSystem/BotReferralActionPage.jsx";
import {BotReferralActionRewardPage} from "./Pages/Referral/ActionRewardSystem/BotReferralActionRewardPage.jsx";
import {BotReferralRuleTagPage} from "./Pages/Referral/RuleTagSystem/BotReferralRuleTagPage.jsx";
import {ReferralActionPage} from "./Pages/Referral/Actions/ReferralActionPage.jsx";
import { Shop } from "./Pages/Shop/Shop.jsx";

const rootElement = document.getElementById('appReact');
const root = createRoot(rootElement);
const props = Object.assign({}, rootElement.dataset);
const data = JSON.parse(props.list);

const csrfToken = $('meta[name="csrf-token"]').attr('content');

root.render(
    <StrictMode>
        {data.mailing && <MailingPage data={data.content} csrfToken={csrfToken}/>}
        {data.mailingCreate && <MailingCreatePage data={data.content} csrfToken={csrfToken}/>}
        {data.botIndex && <BotIndexPage data={data.content} csrfToken={csrfToken}/>}
        {data.botStepIndex && <BotStepIndexPage data={data.content} csrfToken={csrfToken}/>}
        {data.mailingReport && <MailingReportPage data={data.content} csrfToken={csrfToken}/>}
        {data.integrationIndex && <IntegrationIndexPage data={data.content} csrfToken={csrfToken}/>}
        {data.facebookIndex && <FacebookIndexPage data={data.content} csrfToken={csrfToken}/>}
        {data.gtcIndex && <GtcIndexPage data={data.content} csrfToken={csrfToken}/>}
        {data.referralIndex && <ReferralPage data={data.content} csrfToken={csrfToken}/>}
        {data.referralLevelIndex && <ReferralLevelIndexPage data={data.content} csrfToken={csrfToken}/>}
        {data.botReferralLevel && <BotReferralLevelPage data={data.content} csrfToken={csrfToken}/>}
        {data.botReferralAction && <BotReferralActionPage data={data.content} csrfToken={csrfToken}/>}
        {data.botReferralActionReward && <BotReferralActionRewardPage data={data.content} csrfToken={csrfToken}/>}
        {data.botReferralRuleTag && <BotReferralRuleTagPage data={data.content} csrfToken={csrfToken}/>}
        {data.referralAction && <ReferralActionPage data={data.content} csrfToken={csrfToken}/>}
        {data.shop && <Shop data={data.content} csrfToken={csrfToken}/>}
    </StrictMode>
);