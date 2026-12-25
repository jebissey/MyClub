import QuotaManager from './QuotaManager.js';
import MemberManager from './MemberManager.js';
import EmailForm from './EmailForm.js';
import ContactManager from './ContactManager.js';
import EmailTemplatesManager from './EmailTemplatesManager.js';

const quota = new QuotaManager();
const members = new MemberManager();
const form = new EmailForm(quota, members);
const contact = new ContactManager();
const emailTemplates = new EmailTemplatesManager(contact);

members.onChange(() => {
    const count = members.getCheckedIds().length;
    document.getElementById('recipient-count').textContent = count;
    document.getElementById('btn-send').disabled = count === 0 || !!quota.isBlocked();
    quota.refresh(count);
});

quota.onChange(() => {
    const count = members.getCheckedIds().length;
    document.getElementById('btn-send').disabled = count === 0 || !!quota.isBlocked();
});

members.bindEvents();
form.bindEvents();
quota.refresh();
contact.bindEvents();
emailTemplates.bindEvents();
