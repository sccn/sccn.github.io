---
layout: default
title: EEGLAB 2027 Aspet
long_title: EEGLAB 2027 Aspet workshop
parent: Workshops
nav_order: 4.2
---

![Participants of the 2025 EEGLAB workshop in Aspet](https://github.com/user-attachments/assets/52627702-1bc6-4b4b-a04d-3e9a70269055)


EEGLAB Workshop
============================

<span style="color: blue">Aspet France - June 28-July 2nd, 2027
</span>

The 35th EEGLAB Workshop will take place at the Bois Perche, about two hours by
chartered bus from Toulouse. EEGLAB will be taught in both MATLAB and Python, using
[EEGPrep](https://eegprep.org/) for Python, and half a day will be dedicated to deep learning.
Participants will be expected to bring laptops with
MATLAB and Python installed so as to be able to participate in the practical
sessions. The tutorial workshop will introduce and demonstrate the use
of the EEGLAB software environment and EEGLAB-linked tools for
performing advanced analysis of EEG and related data, with detailed
method expositions and practical exercises. There will be an excursion.

A [free symposium on BIDS, open source software, and agentic work](Symposium_OpenSource_2027.html) will precede the workshop in Toulouse.

Registration and cost
---------------------
Space at the workshop is limited to about 40 participants.

To reimburse travel expenses of Workshop faculty and facilities rental,
costs for the workshop will be as follows:

Registration cost is 280 Euros for students and post-docs, 380 Euros for
faculty, and 580 Euros for professionals. These registration costs include
conference space rental, all coffee breaks, and a short excursion.
When registering, participants are also expected to pay for accommodation and all meals at the Bois Perche retreat center (a total of 495 euros). Included accommodation is in a private room at the Bois Perche resort for four nights.

**Registration will open soon.** For any question, please email <eeglab@sccn.ucsd.edu>.

<b>Warning: </b> This workshop is <em>not</em> aimed for real beginners
in EEG - such persons would be wasting much of their time.
Some parts of the workshop are fairly technical. The main topics will be
advanced methods for analyzing EEG and allied behavioral data, methods
including spectral decomposition, independent component analysis,
inverse source analysis, information flow, deep learning, etc. Some other parts of the
workshop will require basic MATLAB or Python scripting capabilities. Some basic
web resources for learning MATLAB and Python are discussed below. Beginners may
also gain experience by applying the steps discussed in the
EEGLAB wiki tutorial to the sample dataset which you can freely
download.

MATLAB tutorial
----------------

*IMPORTANT NOTE:* A portion of the workshop will be dedicated to writing scripts, in MATLAB with EEGLAB and in Python with EEGPrep. Not being able
to understand the syntax of at least one of these languages will mean you will miss out on a large
portion of the workshop.

If you are new to MATLAB or need a refresher, please consult the material on the [Getting started with MATLAB page](/tutorials/misc/tutorial_matlab.html).

If you do not have MATLAB, you can obtain a 30-day trial license for free on the [MathWorks website](https://www.mathworks.com/campaigns/products/trials.html).

Python and EEGPrep tutorial
----------------

[EEGPrep](https://eegprep.org/) is an EEGLAB-compatible toolbox written in Python. Its data structures, function names, and menus follow those of EEGLAB, and it does not require MATLAB.

If you are new to Python or need a refresher, please consult the official [Python tutorial](https://docs.python.org/3/tutorial/).

EEGPrep requires Python 3.12 or later. In a new Python environment, install it with its graphic interface and its optional tools:

```bash
pip install "eegprep[full,console,iclabel]"
```

Then start the graphic interface, together with a Python console:

```bash
eegprep-console
```

The [EEGPrep quickstart](https://eegprep.org/user_guide/quickstart.html) shows the first steps.

Workshop material
-----------------

Workshop materials are provided on a USB flash drive. Copy the entire contents of the drive to your computer. Locate the file eeglab.zip, extract it, and follow the setup instructions. If you are using a Mac, make sure to follow these [instructions](https://www.fieldtriptoolbox.org/faq/matlab/mex_osx/) to enable binary files for source localization.

Workshop Program
------------------------------------------

**This program is provisional.** Topics, speakers, and times may change.
The presented slides will be made available on this page. You only need to bring a
laptop with MATLAB and Python installed. Hands-on sessions are in MATLAB and in Python.

<span style="color: purple">Purple lettering = lecture</span>
<span style="color: orange">Orange lettering = tutorial</span>

### Monday, June 28th

12:30 – 15:45 -- [**Free symposium: BIDS, open source software, and agentic work**](Symposium_OpenSource_2027.html)<br>
(Toulouse CerCo laboratory)

Shuttle bus to Aspet, with three stops in this order:

Time to be confirmed -- Shuttle bus pick up at the CerCo laboratory, after the symposium

Time to be confirmed -- Shuttle bus pick up at Toulouse train station

Time to be confirmed -- Shuttle bus pick up at Toulouse airport

<span style="color: green">Time to be confirmed -- Dinner in Aspet</span>

### Tuesday, June 29th

<span style="color: green">7:00 – 8:30 -- Breakfast</span>

**Overview and ICA Theory/Practice**

<span style="color: purple">8:30 – 9:45 -- Mining event-related brain dynamics I (Scott Makeig, to be confirmed)</span>

<span style="color: purple">9:45 – 10:15 -- EEGLAB overview, in MATLAB and Python (Arnaud Delorme)</span>

<span style="color: green">-- Break --</span>

<span style="color: purple">10:30 – 11:30 -- ICA theory (Scott Makeig, to be confirmed)</span>

<span style="color: orange">11:30 – 13:00 -- Data import, Artifact rejection (Claire Braboszcz, to be confirmed)</span>

<span style="color: green">13:00 – 14:00 -- Lunch</span>

**ICA and source analysis**

<span style="color: orange">14:00 – 15:00 -- ICA decomposition practicum (Claire Braboszcz, to be confirmed)</span> [ICLabel Practice](https://labeling.ucsd.edu/tutorial/practice)

<span style="color: purple">15:00 – 16:15 -- Forward and inverse models - the Dipfit tools (Robert Oostenveld, to be confirmed)</span>

<span style="color: green">-- Break --</span>

<span style="color: purple">16:30 – 17:45 -- EEGLAB Dipfit plugin (Arnaud Delorme)</span>

<span style="color: green">19:45 -- Dinner</span>

### Wednesday, June 30th

<span style="color: green">7:30 – 8:30 -- Breakfast</span>

**Group analysis and ICA clustering in EEGLAB**

<span style="color: purple">8:30 – 9:15 -- The Brain Imaging Data Structure (Robert Oostenveld, to be confirmed)</span>

<span style="color: orange">9:15 – 10:30 -- Creating a STUDY and preprocessing data (Arnaud Delorme)</span>

<span style="color: green">-- Break --</span>

<span style="color: purple">11:20 – 11:50 -- PCA vs. ICA and bootstrapping ICA using RELICA (Fiorenzo Artoni, to be confirmed)</span>

<span style="color: purple">11:50 – 12:30 -- Why cluster ICA components? (Scott Makeig, to be confirmed)</span>

<span style="color: green">12:30 – 14:00 -- Lunch</span>

<span style="color: purple">14:00 – 14:30 -- Practical ICA clustering (Arnaud Delorme)</span>

<span style="color: purple">14:30 – 16:00 -- Statistical analysis: Hierarchical Linear Modelling of EEG data (Cyril Pernet, to be confirmed)</span>

<span style="color: green">-- Break --</span>

<span style="color: green">16:30 – 18:00 -- Hiking excursion</span>

<span style="color: green">19:45 -- Dinner</span>

### Thursday, July 1st

<span style="color: green">7:30 – 8:30 -- Breakfast</span>

**Deep learning**

<span style="color: purple">8:30 – 9:30 -- Deep learning and EEG, introduction (Arnaud Delorme)</span>

<span style="color: purple">9:30 – 10:30 -- Preparing EEG data for deep learning in Python, with EEGPrep and BIDS data (speaker to be confirmed)</span>

<span style="color: green">-- Break --</span>

<span style="color: orange">10:50 – 12:30 -- Hands-on in Python, training and evaluating a model on EEG data (speaker to be confirmed)</span>

<span style="color: green">12:30 – 14:00 -- Lunch</span>

**General Linear Modeling and EEG microstates**

<span style="color: orange">14:00 – 15:00 -- Theory and practice of applying general linear models to EEG data using the LIMO EEGLAB plug-in (Cyril Pernet, to be confirmed)</span>

<span style="color: orange">15:00 – 16:00 -- Continued data processing, STUDY designs and LIMO (Cyril Pernet, to be confirmed, and Arnaud Delorme)</span>

<span style="color: green">-- Break --</span>

<span style="color: orange">16:30 – 17:30 -- EEG microstates (Fiorenzo Artoni, to be confirmed)</span>

<span style="color: green">19:45 -- Dinner</span>

### Friday, July 2nd

<span style="color: green">7:30 – 8:30 -- Breakfast</span>

**Advanced EEG signal processing methods**

<span style="color: purple">8:30 – 9:30 -- Time-frequency decompositions: Theory and practice (Scott Makeig, to be confirmed)</span>

<span style="color: purple">9:30 – 10:15 -- Source information flow and Granger-Causal modeling tools, SIFT and ROIconnect toolbox (Arnaud Delorme)</span>

<span style="color: green">-- Break --</span>

<span style="color: orange">10:30 – 11:30 -- Practicum, small group projects</span>

<span style="color: orange">11:30 – 12:00 -- General discussion</span>

<span style="color: green">12:15 -- Lunch</span>

<span style="color: black">13:00 -- Airport/train station shuttle bus leaves Bois Perche</span>

<span style="color: black">Time to be confirmed -- drop off at Toulouse/Blagnac Airport</span>

<span style="color: black">Time to be confirmed -- drop off at Toulouse Matabiau train station</span>


Further reading
----------------
You can consult a list of relevant EEGLAB papers [here](/others/EEGLAB_References.html).
