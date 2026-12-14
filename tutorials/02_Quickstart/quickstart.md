---
layout: default
title: 2. Quickstart
long_title: 2. Quickstart
categories: tutorial
parent: Tutorials
nav_order: 2
---
Quickstart guide
================

This page lets you import and visualize an EEG dataset. It is a way to get started quickly.

Load the sample EEGLAB dataset
---------------------------

Select menu item <span style="color: brown">File</span> and press sub-menu item
<span style="color: brown">Load existing dataset</span>.

In the rest of the tutorial, we will use the convention:
<span style="color: brown">Menu_item → Submenu_item</span> to refer to a menu
selection (e.g., here select submenu item <span style="color: brown">Load
existing dataset</span> under the top-level
<span style="color: brown">File</span> submenu).

In Unix, the following window will pop up (the aspect ratio of this
window may differ in Windows and MacOS):

![Load dataset window of pop_loadset](/assets/images/Pop_loadset.png)

To learn how to create EEGLAB datasets from your data, see the
tutorial on [Importing data and data
events](/tutorials/04_Import/Importing_Continuous_and_Epoched_Data.html).

Select the tutorial file "eeglab_data.set", which is distributed with
the toolbox, located in the "sample_data" folder of EEGLAB. Then press *Open*.

After EEGLAB loads the dataset, the main EEGLAB window shows
relevant information about it, such as its number of channels, sampling rate,
etc.

![EEGLAB main window after loading the sample dataset](/assets/images/quickstart_main_window_2026.png)

Exploring event values
----------------------

In the tutorial dataset, the EEG.event structure fields *type*,
*position*, and *latency* are specified for each of the 154 events
marked in the dataset.

Select menu <span style="color: brown">Edit → Event values</span> to call up a
window where we can read and edit these values:


![Edit event values window of pop_editeventvals](/assets/images/quickstart_edit_events_2026.png)



Scroll through each event by pressing the *\<* and *\>* buttons, or in steps of 10 using *\<\<*
and *\>\>*.

About this dataset
------------------

We now briefly describe the experiment that produced the sample
dataset to motivate the analysis steps we demonstrate in the rest of the
tutorial. This description is stored as a text field of the dataset,
which you can view and edit.

Select <span style="color: brown">Edit → About this dataset</span>. A
text-editing window pops up, which allows the user to edit a
description of the current dataset. For the sample data, we entered
the following description of the task. Press *SAVE* when done.


![About this dataset window of pop_comments](/assets/images/quickstart_about_dataset_2026.png)

The description of the sample dataset reads:

> During this selective visual attention experiment, stimuli appeared
> briefly in any of five squares arrayed horizontally above a central
> fixation cross. In each experimental block, one (target) box was
> differently colored from the rest. Whenever a square appeared in the
> target box, the subject was asked to respond quickly with a right thumb
> button press. If the stimulus was a circular disk, he was asked to
> ignore it (Makeig et al., J. Neurosci. 19:2665-2680, 1999).
>
> These data were constructed by concatenating three-second epochs from
> one subject, each containing a target square in the attended location
> ('square' events, left-hemifield locations 1 or 2 only) followed by a
> button response ('rt' events). The data were stored in continuous data
> format to illustrate the process of epoch extraction from continuous
> data.

Scrolling through the data
--------------------------

Here we learn how to visualize continuous EEG channel data.

To scroll through the channel data of the current dataset, select
<span style="color: brown">Plot → Channel data (scroll)</span>. This opens
the scrolling data display window of
[eegplot.m](https://github.com/sccn/eeglab/blob/develop/functions/sigprocfunc/eegplot.m)
shown below.

![Scrolling data display window of eegplot](/assets/images/quickstart_scroll_2026.png)

The same window can also be used to mark and reject bad portions of the
data. This is explained in the tutorial on [removing bad data by visual
inspection](/tutorials/06_RejectArtifacts/Scrolling_data.html).

Next steps
----------

You have loaded and visualized your first EEGLAB dataset. The next
chapter, [Dataset management](/tutorials/03_Dataset_management/datasets.html),
explains how EEGLAB stores and handles datasets.
