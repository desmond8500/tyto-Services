<script setup>
import {ref, reactive} from 'vue'

const services=[
['Vidéosurveillance','Visualisez les entrées, les parkings et les zones de stockage. Nous définissons les angles de vue, les caméras et la capacité d’enregistrement selon vos besoins.','M2 5h14v11H2z M16 9l6-3v9l-6-3 M9 16v4m-4 0h8'],
['Contrôle d’accès','Déterminez qui peut entrer dans chaque zone et à quelles heures. Lecteurs de badges, claviers à code et biométrie peuvent être combinés selon le niveau de contrôle souhaité.','M4 21V3h13v18M2 21h20M13 12h-1M20 7v6'],
['Alarme intrusion','Protégez les ouvertures et les espaces intérieurs avec des contacts de porte, des détecteurs de mouvement et des sirènes, en filaire ou par radio.','M5 17v-5a7 7 0 0114 0v5M3 17h18v4H3zM12 1v1M2 4l2 2M22 4l-2 2M9 12a3 3 0 013-3'],
['Détection incendie','Nous installons et entretenons les centrales conventionnelles ou adressables, les détecteurs, les déclencheurs manuels et les diffuseurs sonores.','M12 22C2 22 2 12 7 7q0 4 3 4Q14 7 11 2C22 8 23 22 12 22Z'],
['Domotique','Pilotez vos éclairages, vos volets et vos équipements connectés. Créez des scénarios adaptés à vos départs, à vos retours et à vos horaires.','M2 11L12 2l10 9M5 9v12h14V9M8 13q4-4 8 0M10 16q2-2 4 0M12 18v.2'],
['Maintenance','Planifiez les contrôles périodiques ou demandez un dépannage. Nous testons les équipements, identifions les défauts et proposons les corrections à effectuer.','M21 6l-5 5-3-3 5-5a6 6 0 00-8 7l-8 8 4 4 8-8a6 6 0 007-8Z']];

const open=ref(false), busy=ref(false), status=ref('')
const token=document.querySelector('meta[name="csrf-token"]')?.content
const data=reactive({service:'Conseil sur plusieurs solutions',ville:'',projet:'',client:''})
async function submit(){
  if(busy.value)return
  status.value=''
  if(!token){
    const message = 'Bonjour Tyto Services, je souhaite un devis.\n'+Object.values(data).join('\n')
    window.open('https://wa.me/221777288895?text='+encodeURIComponent(message),'_blank','noopener')
    return
  }
  busy.value=true
  try{
    const res=await fetch('/devis',{method:'POST',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify(data)})
    if(res.status!==201) throw Error()
    status.value='Merci, votre demande a été enregistrée.'
    Object.assign(data,{ville:'',projet:'',client:''})
  }catch{
    status.value='Enregistrement non confirmé. Vérifiez vos informations ou contactez-nous par téléphone.'
  }finally{busy.value=false}
}
</script>
<template>
<header><a href="#" class="logo"><img src="/logo.webp" alt="Tyto Services"></a>
<nav :class="{open}" @click="open=false"><a href="#">Accueil</a><a href="#solutions">Nos solutions</a><a href="#entreprise">L’entreprise</a><a href="#contact">Contact</a></nav><a class="btn" href="#contact">Demander un devis <b>↗</b></a><button id="menu" aria-label="Menu" :aria-expanded="open" @click="open=!open">☰</button></header>
<main><div class="hero"><div class="tag">Sécurité électronique au Sénégal</div><h1>Votre sécurité,<br><em>notre expertise.</em></h1><p>De l’étude à la maintenance, Tyto Services protège vos maisons, vos entreprises et vos sites professionnels à Dakar et dans les régions.</p><div><a class="btn" href="#contact">Demander un devis <b>↗</b></a><a class="more" href="#solutions">Nos solutions <span>↓</span></a></div></div>
<section id="solutions"><div class="tag">Nos savoir-faire</div><h2>Nos solutions de sécurité</h2><div class="grid" id="grid">
<details v-for="[name,desc,path] in services" :key="name">
<summary><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"><path :d="path"/></svg>{{name}}</summary>
<p>{{desc}}</p><a href="#contact" @click="data.service=name">Demander un devis ↗</a>
</details></div></section>
<section id="entreprise" class="split"><div><div class="tag">L’entreprise</div><h2>Tyto Services,<br>à Dakar depuis 2020.</h2></div><div><p>Fondée par Diène Diagne, Tyto Services accompagne les particuliers, les entreprises, les banques et les exploitations agricoles au Sénégal.</p><p>Nous étudions les accès, les zones sensibles et les habitudes des occupants avant de proposer les équipements. Après l’installation, nous assurons la mise en service et la maintenance.</p></div></section>
<section id="contact" class="split"><div><div class="tag">Contact · Dakar, Sénégal</div><h2>Parlons de<br>votre projet.</h2><p>Appelez-nous ou décrivez votre projet pour demander un devis.</p>
<a class="contact" href="tel:+221777288895">+221 77 728 88 95</a>
<a class="contact" href="mailto:contact@tytoservices.com">contact@tytoservices.com</a>
<a class="contact" href="https://wa.me/221777288895">Discuter sur WhatsApp ↗</a></div>
<form @submit.prevent="submit" @input="status=''">
<label>Solution souhaitée<select v-model="data.service"><option>Conseil sur plusieurs solutions</option><option v-for="[name] in services" :key="name">{{name}}</option></select></label>
<label>Ville ou quartier<input required maxlength="120" v-model.trim="data.ville" placeholder="Ex. Ouakam, Dakar"></label>
<label>Votre projet<textarea required maxlength="2000" v-model.trim="data.projet" rows="4" placeholder="Type de bâtiment, zones à protéger, installation existante…"></textarea></label>
<label>Votre nom et vos coordonnées<input required maxlength="200" v-model.trim="data.client" placeholder="Nom, téléphone ou e-mail"></label>
<small>{{ token ? 'Tyto Services conserve ces informations pour traiter votre demande.' : 'Le message sera préparé dans WhatsApp. Vous pourrez le relire avant de l’envoyer.' }}</small>
<button :disabled="busy">{{busy?'Enregistrement…':token?'Envoyer ma demande →':'Continuer sur WhatsApp ↗'}}</button>
<output aria-live="polite">{{status}}</output></form></section></main>
<footer><strong>© Tyto Services</strong><a href="#">Haut de page ↑</a></footer>
</template>