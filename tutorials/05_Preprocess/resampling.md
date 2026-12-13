---
layout: default
title: c. Resampling
long_title: c. Resampling
categories: preproc
parent: 5. Preprocess data
grand_parent: Tutorials
---
Changing the data sampling rate
======

Load the sample EEGLAB dataset
---------------------------------

Select menu item <span style="color: brown">File</span> and press sub-menu item
<span style="color: brown">Load existing dataset</span>. Select the tutorial file "eeglab_data.set" distributed with
the toolbox and located in the "sample_data" folder of EEGLAB. Then press *Open*.

![Image:Pop_loadset.png](/assets/images/Pop_loadset.png)

Change the sampling rate
---------------------------------

The most common use for <span style="color: brown">Tools → Change sampling
rate</span> is to reduce the sampling rate to save memory and disk
storage. A [pop_resample.m](https://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_resample.m) window pops up, asking for the new
sampling rate. The function uses MATLAB *resample.m* (in the Signal
Processing Toolbox). If you do not have this toolbox, it uses spline
interpolation instead. In both cases, it needs the firfilt plugin, which is
distributed with EEGLAB.

![Image:pop_resample.png](/assets/images/pop_resample.png)

You do not need to change the sampling rate for processing the tutorial data since it is already at an acceptable sampling rate.

When resampling, an anti-aliasing low-pass filter (a Kaiser windowed sinc FIR filter) is applied to the data. By default, its cutoff is at 0.9 times the new Nyquist frequency (half the new sampling rate) and its transition band is 0.2 times the new Nyquist frequency. If you resample at 128 Hz, the cutoff is at 57.6 Hz, the passband ends at 51.2 Hz, and the stopband starts at 64 Hz. These values can be changed with the *fc* and *df* inputs of *pop_resample.m* on the command line.
