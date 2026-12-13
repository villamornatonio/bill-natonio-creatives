const contactEmail = 'hello@billnatonio.photo'

export const sitePages = {
  '/services': {
    title: 'Photography Services',
    description: 'Weddings, portraits, family, couple, event, and brand photography by Bill Natonio Creatives in Auckland.',
    eyebrow: 'Services',
    sections: [
      {
        title: 'Weddings',
        body: 'Relaxed, thoughtful wedding photography focused on real emotion, connection, and the details that make your day yours.',
      },
      {
        title: 'Portraits and couples',
        body: 'Natural portrait sessions with gentle direction, available for individuals, couples, and creative personal branding.',
      },
      {
        title: 'Family and events',
        body: 'Honest coverage of family milestones and events, with an emphasis on genuine moments rather than stiff poses.',
      },
      {
        title: 'Brand and visual storytelling',
        body: 'A consistent collection of photographs for businesses, makers, and creatives that need images with a clear, human story.',
      },
    ],
  },
  '/faq': {
    title: 'Frequently Asked Questions',
    description: 'Answers to common questions about bookings, locations, image delivery, travel, and photography sessions.',
    eyebrow: 'FAQ',
    sections: [
      {
        title: 'Where are you based?',
        body: 'Bill Natonio Creatives is based in Auckland, New Zealand, and is available for travel by arrangement.',
      },
      {
        title: 'How do I book a session?',
        body: 'Send an enquiry through the contact form with your preferred date, location, type of photography, and any other useful details.',
      },
      {
        title: 'How far in advance should I enquire?',
        body: 'For weddings and major events, contacting the studio as early as possible is recommended. Portrait and smaller sessions may be available on shorter notice.',
      },
      {
        title: 'When will I receive my photographs?',
        body: 'Delivery timing depends on the type and scope of the project and will be confirmed in your individual agreement before booking.',
      },
      {
        title: 'Can I request a location or travel outside Auckland?',
        body: 'Yes. Location and travel requests are welcome and will be reviewed with any relevant travel costs included in the quote.',
      },
      {
        title: 'Can I share my photographs online?',
        body: 'Personal sharing and printing terms are confirmed in your client agreement. Commercial use, resale, or third-party licensing requires written permission.',
      },
    ],
  },
  '/privacy-policy': {
    title: 'Privacy Policy',
    description: 'How Bill Natonio Creatives collects, uses, protects, and retains website enquiry and analytics information.',
    eyebrow: 'Privacy',
    sections: [
      {
        title: 'Information collected',
        body: 'When you use the contact form, the information you provide—such as your name, email address, phone number, subject, and message—is stored so your enquiry can be answered.',
      },
      {
        title: 'How information is used',
        body: 'Contact information is used to respond to enquiries, arrange services, and maintain a record of communications. It is not sold or used for unrelated advertising.',
      },
      {
        title: 'Anonymous website analytics',
        body: 'The website records aggregated page-view, referrer, and anonymous daily visitor counts to understand site use. Raw IP addresses, browser user-agent strings, and individual browsing histories are not stored. Aggregated analytics older than 90 days are removed automatically.',
      },
      {
        title: 'Cookies and local storage',
        body: 'Required browser storage may be used for security and site functionality. Anonymous analytics uses a visitor identifier only after consent is accepted. Visitors can reject or later change analytics consent through Cookie settings. The site also respects browser Do Not Track settings. Google reCAPTCHA protects the contact form and is subject to Google’s privacy terms.',
      },
      {
        title: 'Email and retention',
        body: 'Contact enquiries are retained for business communication and record-keeping purposes. You may request access, correction, or deletion of an enquiry where applicable.',
      },
      {
        title: 'Your choices and contact',
        body: `For privacy questions or requests, contact ${contactEmail}.`,
      },
      {
        title: 'Policy updates',
        body: 'This policy may be updated when the website or its services change. The current version is published on this page.',
      },
    ],
  },
  '/terms': {
    title: 'Terms of Use',
    description: 'Terms governing use of the Bill Natonio Creatives website and its photography content.',
    eyebrow: 'Terms',
    sections: [
      {
        title: 'Website information',
        body: 'Website descriptions, services, availability, and pricing enquiries are general information. A booking is confirmed only through a separate written agreement.',
      },
      {
        title: 'Photography and copyright',
        body: 'Photographs, text, branding, and design on this website are protected by copyright and may not be copied, reproduced, resold, or used commercially without written permission.',
      },
      {
        title: 'Portfolio content',
        body: 'Portfolio images demonstrate the style and range of the work. Exact outcomes depend on location, light, timing, and the requirements agreed for each assignment.',
      },
      {
        title: 'Enquiries and bookings',
        body: 'Submitting an enquiry does not create a booking. Dates, deliverables, payment terms, usage rights, cancellation terms, and delivery schedules are governed by the client agreement for each project.',
      },
      {
        title: 'External links',
        body: 'Social-media and other external links are provided for convenience. Bill Natonio Creatives is not responsible for the content or privacy practices of external websites.',
      },
      {
        title: 'Contact',
        body: `Questions about these terms can be sent to ${contactEmail}.`,
      },
    ],
  },
}

export const validSitePaths = ['/', ...Object.keys(sitePages)]
export const errorPages = {
  '/500': {
    title: 'Something went wrong',
    description: 'The site encountered an unexpected problem. Your information has not been lost.',
    eyebrow: '500',
    sections: [{
      title: 'Please try again',
      body: 'Refresh the page or return home. If the problem continues, contact Bill Natonio Creatives by email.',
    }],
    action: { href: '/', label: 'Back to homepage →' },
  },
  '/maintenance': {
    title: 'We will be back soon',
    description: 'Bill Natonio Creatives is briefly unavailable while scheduled improvements are completed.',
    eyebrow: 'Maintenance',
    sections: [{
      title: 'Thank you for your patience',
      body: 'The gallery, contact form, and booking enquiries will return as soon as maintenance is complete.',
    }],
    action: { href: '/', label: 'Try homepage again →' },
  },
}

export const pageForPath = (path) => {
  const normalized = path.replace(/\/+$/, '') || '/'
  return sitePages[normalized] || null
}

export const errorPageForPath = (path) =>
  errorPages[path.replace(/\/+$/, '') || '/'] || null
