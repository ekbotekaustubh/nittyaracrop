(function () {
	'use strict';

	// 1. Mobile Navigation Drawer
	const menuBtn = document.getElementById('nittyara-menu-toggle');
	const drawer = document.getElementById('nittyara-mobile-drawer');
	if (menuBtn && drawer) {
		menuBtn.addEventListener('click', function () {
			const open = drawer.classList.toggle('is-open');
			menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// 2. Hero Slider (5s auto-rotate, arrows, dots, swipe)
	const slider = document.querySelector('.nittyara-hero-section');
	if (slider) {
		const track = slider.querySelector('.nittyara-slider-track');
		const slides = slider.querySelectorAll('.nittyara-slide');
		const dots = slider.querySelectorAll('.nittyara-slider-dot');
		const prevBtn = slider.querySelector('.nittyara-slider-prev');
		const nextBtn = slider.querySelector('.nittyara-slider-next');
		let current = 0;
		let timer = null;

		const goTo = function (idx) {
			if (!slides.length) return;
			current = (idx + slides.length) % slides.length;
			track.style.transform = 'translateX(-' + (current * 100) + '%)';
			dots.forEach(function (d, i) {
				d.classList.toggle('is-active', i === current);
			});
		};

		const startAuto = function () {
			stopAuto();
			timer = setInterval(function () { goTo(current + 1); }, 5000);
		};
		const stopAuto = function () {
			if (timer) clearInterval(timer);
		};

		if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); startAuto(); });
		if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); startAuto(); });
		dots.forEach(function (dot, idx) {
			dot.addEventListener('click', function () { goTo(idx); startAuto(); });
		});

		let touchStartX = 0;
		slider.addEventListener('touchstart', function (e) { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
		slider.addEventListener('touchend', function (e) {
			const dx = e.changedTouches[0].screenX - touchStartX;
			if (Math.abs(dx) > 45) {
				goTo(dx < 0 ? current + 1 : current - 1);
				startAuto();
			}
		}, { passive: true });

		slider.addEventListener('mouseenter', stopAuto);
		slider.addEventListener('mouseleave', startAuto);
		startAuto();
	}

	// 3. Interactive Mulder's Chart
	const mulderRoot = document.querySelector('.nittyara-mulder-interactive');
	if (mulderRoot) {
		const isMr = mulderRoot.getAttribute('data-lang') === 'mr';
		const panel = document.getElementById('nittyara-mulder-panel');
		const data = {
			N: {
				enName: 'Nitrogen (N)', mrName: 'नत्र (N)',
				antEn: 'Excess N reduces uptake of Potassium (K), Boron (B), and Copper (Cu).',
				antMr: 'अतिरिक्त नत्रामुळे पालाश (K), बोरॉन (B) आणि तांबे (Cu) उपलब्धता कमी होते.',
				synEn: 'Balanced N boosts demand/uptake of Magnesium (Mg) and Molybdenum (Mo).',
				synMr: 'संतुलित नत्र मॅग्नेशियम (Mg) आणि मॉलिब्डेनम (Mo) शोषण वाढवतो.',
				recEn: 'Use Nittyara NPK Consortia or 19:19:19 / 17:44:00 for balanced vegetative vigour.',
				recMr: 'संतुलित वाढीसाठी नित्यारा NPK Consortia किंवा 19:19:19 / 17:44:00 वापरा.'
			},
			P: {
				enName: 'Phosphorus (P)', mrName: 'स्फुरद (P)',
				antEn: 'High P locks up Zinc (Zn), Iron (Fe), Calcium (Ca), and Copper (Cu) in soil.',
				antMr: 'अतिरिक्त स्फुरदामुळे जमिनीत झिंक (Zn), लोह (Fe), कॅल्शियम (Ca) व तांबे (Cu) अडकतात.',
				synEn: 'Works synergistically with Magnesium (Mg) for ATP energy transfer and root growth.',
				synMr: 'मॅग्नेशियम (Mg) सोबत कार्य करून मुळांची वाढ आणि ऊर्जा निर्मिती वाढवते.',
				recEn: 'Use Nittyara Mycorrhiza VAM / Mycobooster or 12:61:00 / 00:60:20 to unlock fixed P.',
				recMr: 'अडकलेला स्फुरद मोकळा करण्यासाठी मायकोबूस्टर (VAM) किंवा 12:61:00 / 00:60:20 वापरा.'
			},
			K: {
				enName: 'Potassium (K)', mrName: 'पालाश (K)',
				antEn: 'Excess K competes with Calcium (Ca), Magnesium (Mg), Boron (B), and Nitrogen (N).',
				antMr: 'जास्त पालाशामुळे कॅल्शियम (Ca), मॅग्नेशियम (Mg) आणि बोरॉन (B) ची कमतरता जाणवू शकते.',
				synEn: 'Supports Iron (Fe) and Manganese (Mn) translocation and boosts sugar movement.',
				synMr: 'लोह (Fe) व मँगनीज (Mn) वाहतुकीस मदत करून फळांतील साखर व वजन वाढवते.',
				recEn: 'Choose Nittyara 00:00:50, 00:48:47, or Krushi Kisan Potash (PDM 14.5%).',
				recMr: 'उत्कृष्ट दर्जासाठी नित्यारा 00:00:50, 00:48:47 किंवा कृषी किसान पोटॅश वापरा.'
			},
			Ca: {
				enName: 'Calcium (Ca)', mrName: 'कॅल्शियम (Ca)',
				antEn: 'High Ca antagonizes Boron (B), Potassium (K), Magnesium (Mg), Phosphorus (P), Fe, Mn, and Zn.',
				antMr: 'जास्त कॅल्शियममुळे बोरॉन (B), पालाश (K), मॅग्नेशियम (Mg), लोह आणि झिंक शोषण कमी होते.',
				synEn: 'Essential for strong cell walls and root tip division alongside Nitrogen.',
				synMr: 'पेशी भित्तिका मजबूत ठेवण्यासाठी व मुळांच्या वाढीसाठी अत्यंत आवश्यक.',
				recEn: 'Apply Nittyara Calcium Liquid 11% or Calcium Nitrate separately from phosphate/sulphate.',
				recMr: 'नित्यारा कॅल्शियम लिक्विड ११% किंवा कॅल्शियम नायट्रेट स्फुरद/सल्फेटपासून स्वतंत्र द्या.'
			},
			Mg: {
				enName: 'Magnesium (Mg)', mrName: 'मॅग्नेशियम (Mg)',
				antEn: 'Excess Mg suppresses Calcium (Ca) and Potassium (K) uptake.',
				antMr: 'जास्त मॅग्नेशियममुळे कॅल्शियम (Ca) आणि पालाश (K) शोषणावर परिणाम होतो.',
				synEn: 'Boosts Phosphorus (P) mobility and powers chlorophyll synthesis.',
				synMr: 'स्फुरद (P) हालचाल वाढवून पानांमध्ये हरितद्रव्य (क्लोरोफिल) तयार करते.',
				recEn: 'Use Magnesium Sulphate or Nittyara 6:45:6:5+5MgO+TE / 15:5:30(+2MgO)+TE.',
				recMr: 'नित्यारा मॅग्नेशियम सल्फेट किंवा 15:5:30(+2MgO)+TE वापरा.'
			},
			Fe: {
				enName: 'Iron (Fe)', mrName: 'लोह (Fe)',
				antEn: 'High Phosphorus, Manganese, or alkaline pH causes severe Iron chlorosis.',
				antMr: 'जास्त स्फुरद किंवा क्षारयुक्त जमिनीत लोहाची कमतरता (पाने पिवळी पडणे) दिसते.',
				synEn: 'Works cleanly with Potassium (K) in chelated EDTA form.',
				synMr: 'चिलेटेड स्वरूपात पालाश (K) बरोबर उत्तम परिणाम देते.',
				recEn: 'Use Nittyara 00:42:47 (+2.8% Fe) or Nutrifit DF (Maharashtra Grade No. 2).',
				recMr: 'पिवळेपणा टाळण्यासाठी 00:42:47 (+2.8% Fe) किंवा न्यूट्रीफीट DF वापरा.'
			},
			Mn: {
				enName: 'Manganese (Mn)', mrName: 'मँगनीज (Mn)',
				antEn: 'Excess Mn competes with Iron (Fe), Calcium (Ca), and Magnesium (Mg).',
				antMr: 'जास्त मँगनीजमुळे लोह (Fe) आणि कॅल्शियम (Ca) शोषणात अडथळा येतो.',
				synEn: 'Supports photosynthesis and enzyme activation alongside Potassium.',
				synMr: 'प्रकाशसंश्लेषण व विकर कार्यात महत्त्वाची भूमिका बजावते.',
				recEn: 'Supplied in balanced proportion in Nutrifit DF (Mn 1.0%) and +TE WSF grades.',
				recMr: 'न्यूट्रीफीट DF (Mn १.०%) आणि +TE डब्ल्यूएसएफ मध्ये संतुलित प्रमाणात उपलब्ध.'
			},
			Zn: {
				enName: 'Zinc (Zn)', mrName: 'झिंक (Zn)',
				antEn: 'High Phosphorus (P) and Iron (Fe) inhibit Zinc absorption.',
				antMr: 'अतिरिक्त स्फुरद (P) आणि लोह (Fe) मुळे झिंकचे शोषण मंदावते.',
				synEn: 'Promotes auxin hormone synthesis for internode elongation and flowering.',
				synMr: 'ऑक्झिन संप्रेरक निर्मितीद्वारे फुटी व फुलांची वाढ वेगवान करते.',
				recEn: 'Use Nittyara Zinchel EDTA (Zn 12%) or NPK 05:55:17 ZINC + TE.',
				recMr: 'नित्यारा झिंकेल EDTA (झिंक १२%) किंवा 05:55:17 ZINC + TE वापरा.'
			},
			Cu: {
				enName: 'Copper (Cu)', mrName: 'तांबे (Cu)',
				antEn: 'Excess Cu reduces Iron (Fe), Molybdenum (Mo), and Zinc (Zn) availability.',
				antMr: 'अतिरिक्त तांब्यामुळे लोह (Fe) आणि मॉलिब्डेनम (Mo) ची उपलब्धता घटते.',
				synEn: 'Essential for chlorophyll stability and lignin strength.',
				synMr: 'हरितद्रव्य टिकवून ठेवण्यासाठी आणि खोड मजबुतीसाठी उपयुक्त.',
				recEn: 'Use Copper Sulphate or Nutrifit DF (Cu 1.0%) as recommended.',
				recMr: 'शिफारसीनुसार कॉपर सल्फेट किंवा न्यूट्रीफीट DF (Cu १.०%) वापरा.'
			},
			B: {
				enName: 'Boron (B)', mrName: 'बोरॉन (B)',
				antEn: 'High Calcium (Ca) and Potassium (K) reduce Boron uptake in flowering stages.',
				antMr: 'फुलोऱ्यात जास्त कॅल्शियम व पालाशमुळे बोरॉनची कमतरता येऊ शकते.',
				synEn: 'Improves Calcium mobility, pollen viability, and prevents fruit cracking.',
				synMr: 'परागीभवन सुधारते, फळ तडकणे थांबवते आणि कॅल्शियम वहन वाढवते.',
				recEn: 'Spray Nittyara Borofit (Boron 20%) at 1–1.5 gm/Ltr.',
				recMr: 'नित्यारा बोरोफिट (बोरॉन २०%) १ ते १.५ ग्रॅम प्रति लिटर पाण्यातून फवारा.'
			},
			Mo: {
				enName: 'Molybdenum (Mo)', mrName: 'मॉलिब्डेनम (Mo)',
				antEn: 'High Sulphur/Copper and very acidic soils reduce Molybdenum availability.',
				antMr: 'अति-आम्लयुक्त जमीन व जास्त सल्फरमुळे मॉलिब्डेनम कमी उपलब्ध होते.',
				synEn: 'Synergistic with Nitrogen (N) and Phosphorus (P) for nitrate reduction & legume nodules.',
				synMr: 'नत्र स्थिरीकरण व शेंगांवरील गाठींच्या वाढीसाठी नत्र व स्फुरदासोबत पूरक.',
				recEn: 'Included in Nutrifit DF (Mo 0.1%) and Nittyara +TE custom WSF grades.',
				recMr: 'न्यूट्रीफीट DF (Mo ०.१%) आणि +TE डब्ल्यूएसएफ मध्ये समाविष्ट.'
			}
		};

		const renderNutrient = function (key) {
			const item = data[key];
			if (!item || !panel) return;
			panel.innerHTML =
				'<h4 style="margin-bottom:8px;">' + (isMr ? item.mrName : item.enName) + '</h4>' +
				'<p style="margin:6px 0;"><strong style="color:#B71C1C;">' + (isMr ? 'बाधक परिणाम (Antagonism): ' : 'Antagonism: ') + '</strong>' + (isMr ? item.antMr : item.antEn) + '</p>' +
				'<p style="margin:6px 0;"><strong style="color:#244F2F;">' + (isMr ? 'पूरक परिणाम (Synergism): ' : 'Synergism: ') + '</strong>' + (isMr ? item.synMr : item.synEn) + '</p>' +
				'<p style="margin:8px 0 0;font-weight:700;color:#358EA9;">' + (isMr ? item.recMr : item.recEn) + '</p>';
		};

		mulderRoot.querySelectorAll('.nittyara-nutrient-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				mulderRoot.querySelectorAll('.nittyara-nutrient-btn').forEach(function (b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				renderNutrient(btn.getAttribute('data-nutrient'));
			});
		});
		renderNutrient('N');

		// Soil pH Slider
		const sliderPh = document.getElementById('nittyara-ph-slider');
		const phVal = document.getElementById('nittyara-ph-value');
		const phAdvice = document.getElementById('nittyara-ph-advice');
		const updatePh = function () {
			if (!sliderPh || !phVal || !phAdvice) return;
			const v = parseFloat(sliderPh.value);
			phVal.textContent = v.toFixed(1);
			if (v < 5.5) {
				phAdvice.textContent = isMr
					? 'pH ' + v.toFixed(1) + ' (आम्लयुक्त): स्फुरद, कॅल्शियम व मॉलिब्डेनम अडकू शकतात. माती सुधारणेसाठी Paripurna / Humax-G आणि Mycorrhiza VAM वापरा.'
					: 'pH ' + v.toFixed(1) + ' (Acidic): P, Ca, and Mo availability drops. Support root uptake with Humax-G, Organic Manure & Mycorrhiza VAM.';
			} else if (v <= 7.2) {
				phAdvice.textContent = isMr
					? 'pH ' + v.toFixed(1) + ' (उत्तम संतुलित): बहुतेक सर्व अन्नद्रव्ये आणि जिवाणू खते सर्वाधिक कार्यक्षमतेने काम करतात!'
					: 'pH ' + v.toFixed(1) + ' (Optimal Range): Maximum nutrient solubility and 5x10^8 CFU/ml microbial activity!';
			} else {
				phAdvice.textContent = isMr
					? 'pH ' + v.toFixed(1) + ' (क्षारयुक्त / Alkaline): लोह, झिंक, मँगनीज व स्फुरद अडकतात व ठिबक चोक होऊ शकते. नित्याराचे लो-pH डब्ल्यूएसएफ, Zinchel EDTA व Ecomix वापरा.'
					: 'pH ' + v.toFixed(1) + ' (Alkaline): Fe, Zn, Mn & P lock up and drip lines scale. Use Nittyara Low-pH European WSF, Bentonite Sulphur & Zinchel EDTA.';
			}
		};
		if (sliderPh) {
			sliderPh.addEventListener('input', updatePh);
			updatePh();
		}
	}

	// 4. Single Product Gallery Switcher
	const mainImg = document.getElementById('nittyara-gallery-main-img');
	if (mainImg) {
		document.querySelectorAll('.nittyara-gallery-thumb').forEach(function (thumb) {
			thumb.addEventListener('click', function () {
				document.querySelectorAll('.nittyara-gallery-thumb').forEach(function (t) { t.classList.remove('is-active'); });
				thumb.classList.add('is-active');
				mainImg.src = thumb.getAttribute('data-full') || thumb.src;
			});
		});
	}

	// 5. AJAX Enquiry Form
	document.querySelectorAll('.nittyara-enquiry-form').forEach(function (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			const feedback = form.querySelector('.nittyara-form-feedback');
			const btn = form.querySelector('button[type="submit"]');
			if (!window.nittyaraData || !window.nittyaraData.ajaxUrl) return;
			btn.disabled = true;
			feedback.className = 'nittyara-form-feedback';
			feedback.textContent = '...';

			fetch(window.nittyaraData.ajaxUrl, {
				method: 'POST',
				body: new FormData(form),
				credentials: 'same-origin'
			})
			.then(function (r) { return r.json(); })
			.then(function (res) {
				btn.disabled = false;
				if (res.success) {
					feedback.className = 'nittyara-form-feedback is-success';
					feedback.textContent = res.data.message;
					form.reset();
				} else {
					feedback.className = 'nittyara-form-feedback is-error';
					feedback.textContent = (res.data && res.data.message) ? res.data.message : 'Submission error.';
				}
			})
			.catch(function () {
				btn.disabled = false;
				feedback.className = 'nittyara-form-feedback is-error';
				feedback.textContent = 'Network error. Please contact us on WhatsApp (+91 9511918695).';
			});
		});
	});

	// 6. Floating WhatsApp Menu
	const waTrigger = document.getElementById('nittyara-wa-trigger');
	const waMenu = document.getElementById('nittyara-wa-menu');
	if (waTrigger && waMenu) {
		waTrigger.addEventListener('click', function (e) {
			e.stopPropagation();
			const open = waMenu.classList.toggle('is-open');
			waTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('click', function (e) {
			if (!waMenu.contains(e.target) && e.target !== waTrigger) {
				waMenu.classList.remove('is-open');
				waTrigger.setAttribute('aria-expanded', 'false');
			}
		});
	}
})();
